$(document).ready(function(){

});

function check_ticket(id){


	$.ajax({
		type:'GET',
		url:'../check_ticket',
		data:{
			id:id
		},
		dataType:'json',
		success:function(data){

			console.log(data);
			var counts = data[0].total;
			var ticket_for = data[0].Ticket_for;
			var ticket_status = data[0].ticket_status;
			console.log(ticket_status);

			if (counts > 0) {
	            var conf= confirm("There's already "+ ticket_status +" "+ ticket_for +" TCT for that link. Do you want to create another TCT?");
	            if (conf == true){
	               window.open('../create-ticket/'+id).focus();
	            }else{
	              location.reload();
	            }
	        }else{
	        	window.open('../create-ticket/'+id).focus();
	        }

		}
	});
}