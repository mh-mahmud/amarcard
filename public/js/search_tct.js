$(document).ready(function(){
	//manage_tct();
});

var destroy = "no";

function manage_tct(){

	var satrt_date = $("#satrt_date").val(); 
	var end_date = $("#end_date").val();
	var msatrt_date = $("#msatrt_date").val();
	var mend_date = $("#mend_date").val(); 
	var service_type = $("#service_type").val();
	var category = $("#category").val();
	var sub_category = $("#sub_category").val(); 
	var created_by = $("#created_by").val();
	var department = $("#department").val();
	var status = $("#status").val(); 
	var sw = $("#sw").val();
	var client_name = $("#client_name").val();
	var area_code = $("#area_code").val(); 
	var tct_number = $("#tct_number").val();
	var token = $("#token").val();
	var district = $("#district").val();
	

	$.ajax({
		type:'GET',
		url:'./tct_data',
		data:{
			satrt_date:satrt_date,
			end_date:end_date,
			msatrt_date:msatrt_date,
			mend_date:mend_date,
			service_type:service_type,
			category:category,
			sub_category:sub_category,
			created_by:created_by,
			department:department,
			status:status,
			sw:sw,
			client_name:client_name,
			area_code:area_code,
			tct_number:tct_number,
			district:district,
			_token:token
		},
		dataType:'json',
		success:function(data){

			if(destroy == "yes")
            {
                $("#sample_1").dataTable().fnDestroy();
                destroy = "no";
            }
            $('#sample_1 tr').remove();
            $('#sample_1 th').remove();
            $('#sample_1 thead').empty();
            $('#sample_1 tbody').empty();
            $("#sample_1 thead").append("<tr><th>#SL</th><th>TCT No</th><th>Status</th><th>Assign</th><th>Assigned Department</th><th>TCT Created Time</th><th>Client</th><th>Branch</th><th>POP</th><th>Device</th><th>Link Tyke</th><th>PORT</th><th>Priority</th><th>Category</th><th>Sub Category</th><th>Restoration Time</th><th>Root Cause</th><th>Duration (Hours)</th><th>Created by</th><th>Solved by</th><th>Closed by</th></tr>");

			console.log(data);

			var check = "<input type=\"checkbox\" name=\"checkAll\" id=\"checkAll\" onclick=\"myFunction()\">";

			
			var x = 1;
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
				$("#sample_1 tbody").append("<tr>"+
					
					"<td>"+ x +"</td>"+
					"<td>"+viewTCT+"</td>"+
					"<td>"+element.ticket_status+"</td>"+
					"<td>"+element.assign+"</td>"+
					"<td>"+element.assigned_dept+"</td>"+
					"<td>"+element.created_at +"</td>"+
					"<td>"+element.client_name +"</td>"+
					"<td>"+element.branch +"</td>"+
					"<td>"+element.pop_name +"</td>"+
					"<td>"+element.device_name +"</td>"+
					"<td>"+element.ticket_for +"</td>"+
					"<td>"+element.sw_port +"</td>"+
					"<td>"+element.priority +"</td>"+
					"<td>"+element.category +"</td>"+
					"<td>"+element.sub_category +"</td>"+
					"<td>"+element.restoration_time +"</td>"+
					"<td>"+element.root_cause +"</td>"+
					"<td>"+element.duration +"</td>"+
					"<td>"+element.created_by +"</td>"+
					"<td>"+element.solved_by +"</td>"+
					"<td>"+element.closed_by +"</td>"+
					
					
					"</tr>"
					);

				x = x+1;

			});
			
			$("#sample_1").DataTable({
                "destroy":true,
                "processing": true,
                "bserverSide": true,
                "scrollX": true,
                paging: false,
                fixedHeader: true,
                dom: 'Bfrtip',
		        buttons: [
		            'csv'
		        ]   
            });
            destroy = "yes";
			
		}

	});

}

// ajax DataTable


function filterData (){
    
    var satrt_date = $("#satrt_date").val(); 
	var end_date = $("#end_date").val();
	var msatrt_date = $("#msatrt_date").val();
	var mend_date = $("#mend_date").val(); 
	var service_type = $("#service_type").val();
	var category = $("#category").val();
	var sub_category = $("#sub_category").val(); 
	var created_by = $("#created_by").val();
	var department = $("#department").val();
	var status = $("#status").val(); 
	var sw = $("#sw").val();
	var client_name = $("#client_name").val();
	var area_code = $("#area_code").val(); 
	var tct_number = $("#tct_number").val();
	var token = $("#token").val();
    
    var x = 1;
    var totalRecord = 0;
    $("#sample_1 tbody").empty();
    
    $.ajax({ 
        type: 'POST', 
        url: './search_data_count',
        data: {
            satrt_date:satrt_date,
			end_date:end_date,
			msatrt_date:msatrt_date,
			mend_date:mend_date,
			service_type:service_type,
			category:category,
			sub_category:sub_category,
			created_by:created_by,
			department:department,
			status:status,
			sw:sw,
			client_name:client_name,
			area_code:area_code,
			tct_number:tct_number,
			_token:token
            
        }, 
        dataType: 'json',
        success: function (data) { 
            if(destroy == "yes")
            {
                $("#sample_1").dataTable().fnDestroy();
                destroy = "no";
            }


            $('#sample_1 tr').remove();
            $('#sample_1 th').remove();
            $('#sample_1 thead').empty();
            $('#sample_1 tbody').empty();
            
            console.log(data);

            
            $.each(data, function(index, element) {
               totalRecord = element.TotalCount;
            });

            if(totalRecord == 0) {
                $('#sample_1 tr').remove();
                $('#sample_1 th').remove();
                $('#sample_1 thead').append("<tr><th>#SL</th><th>TCT No</th><th>Status</th><th>Assign</th><th>Assigned Department</th><th>TCT Created Time</th><th>Client</th><th>Branch</th><th>POP</th><th>Device</th><th>PORT</th><th>Priority</th><th>Category</th><th>Sub Category</th><th>Description</th><th>Created by</th></tr>");
                $('#sample_1 thead').append("<tr><td colspan=\"16\" class=\"text-center \" style=\"color:red\"> no data available in table </td></tr>");
                return false;
                
            }

            $('#sample_1 thead').append("<tr><th>#SL</th><th>TCT No</th><th>Status</th><th>Assign</th><th>Assigned Department</th><th>TCT Created Time</th><th>Client</th><th>Branch</th><th>POP</th><th>Device</th><th>PORT</th><th>Priority</th><th>Category</th><th>Sub Category</th><th>Description</th><th>Created by</th></tr>");

            $("#sample_1").DataTable({
                "processing": true,
                "serverSide": true,
                "filter": false,
                "scrollX": true,
                "lengthMenu": [20, 40, 60, 80, 100],
                "pageLength": 10,
                "ajax":{ 
                    type: 'POST', 
                    url: './search_data',
                    data: {
                        satrt_date:satrt_date,
						end_date:end_date,
						msatrt_date:msatrt_date,
						mend_date:mend_date,
						service_type:service_type,
						category:category,
						sub_category:sub_category,
						created_by:created_by,
						department:department,
						status:status,
						sw:sw,
						client_name:client_name,
						area_code:area_code,
						tct_number:tct_number,
						_token:token,
                        totalRecord : totalRecord
                   }
               }
            });

            destroy = "yes";

            

        }
    });

}