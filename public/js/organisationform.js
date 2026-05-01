$(document).ready(function(){

	load();
});


function load(){
	$.ajax({
		type:'GET',
		url:'./vieworganisation',
		data:{

		},
		dataType:'json',
		success:function(data){
			//consol.log(data);
			$.each(data,function(index,element){
				$('#name').val(element.name);
				$('#email').val(element.email);
				$('#mobile').val(element.mobile);
				$('#address').val(element.address);
				$('#title').val(element.title);
				$('#designation').val(element.designation);
				$('#description').val(element.description);
				$('#logo').attr("src", element.logourl );
				$("#userapi").text(element.userapi);
				$("#passapi").text(element.passapi);
				$("#smsapi").text(element.smsapi);
				$("#obdapi").text(element.obdapi);
				
			});
		}
	});
}