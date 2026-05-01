$(document).ready(function(){
	count_tct();
});

function count_tct(){
	//alert('hello');
	$.ajax({
		type:'GET',
		url:'./dept_open_tct',
		data:{},
		dataType:'json',
		success:function(data){
			console.log(data);
			$("#dept_tct_alert tbody").empty();
			$.each(data['data'],function(index,element){
				var button = "<a href=\"./agent-view-ticket/"+element.id+"\">"+element.tct_no+"</a>"
				$("#dept_tct_alert tbody").append("<tr>"+
					"<td>"+element.client_name+"</td>"+
					"<td>"+element.branch+"</td>"+
					"<td>"+button+"</td>"+
					"</tr>");
			});
			$.each(data['update_data'],function(index,element){
				var button = "<a href=\"./agent-view-ticket/"+element.id+"\">"+element.tct_no+"</a>"
				$("#dept_pending_alert tbody").append("<tr>"+
					"<td>"+element.client_name+"</td>"+
					"<td>"+element.branch+"</td>"+
					"<td>"+button+"</td>"+
					"</tr>");
			});
			
			$.each(data['total'],function(index,element){
				console.log(element.Total);
				$("#dept_tct_number").text(element.Total);
			});
			$.each(data['update_total'],function(index,element){
				console.log('update'+element.Total);
				$("#dept_tct_num").text(element.Total);
			});
			
		}
	});
}