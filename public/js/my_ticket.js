$(document).ready(function(){
	//alert('hello');
	load_dept();
	count_tct();
	

});

function count_tct(){
	//alert('hello');
	$.ajax({
		type:'GET',
		url:'./my_open_tct',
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
			$.each(data['solved_total'],function(index,element){
				console.log('solved_total'+element.Total);
				$("#solved_tct").text(element.Total);
			});
			$.each(data['access_total'],function(index,element){
				console.log('access_total '+element.Total);
				$("#access_tct").text(element.Total);
			});

			console.log(data);
			$("#update_alert tbody").empty();
			$.each(data['new_update_data'],function(index,element){
				//var button = "<a onclick=\"notification_update("+element.tct_id+")\">"+element.ticket_id+"</a>";
				var button = "<a href=\"./update_notification/"+element.tct_id+"\">"+element.ticket_id+"</a>"
				$("#update_alert tbody").append("<tr>"+
					
					"<td>"+button+"</td>"+
					"</tr>");
			});
			
			$.each(data['new_update_count'],function(index,element){
				console.log('update'+element.Total);
				$("#update_tct").text(element.Total);
			});
			
		}
	});
}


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

    $("div.modal-data").empty();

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

    	}
    });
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
	var C_ID = $("#C_ID").val();
	var token = $("#token").val();
	var ticket_for = $("input[type='radio'][name='ticket_for']:checked").val();
    ticket_for = (ticket_for) ? ticket_for : "-1";

	//alert('hello');
	console.log('id = '+id);
	console.log('C_ID = '+C_ID);

	$.ajax({
		type:'POST',
		url:'./add_client_save',
		data:{
			id:id,
			C_ID:C_ID,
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
