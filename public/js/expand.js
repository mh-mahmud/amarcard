$(document).ready(function(){
	//alert('hello');
	//load_dept();
	manage_tct();
	$('#example tbody td').on('click', '.details-control', function () {
		alert('hello');
	    /*var tr = $(this).closest('tr');
	    var row = table.row( tr );

	    if ( row.child.isShown() ) {
	        // This row is already open - close it
	        row.child.hide();
	        tr.removeClass('shown');
	    }
	    else {
	        // Open this row
	        row.child( format(row.data()) ).show();
	        tr.addClass('shown');
	    }*/
	} );

});

function manage_tct(){
	$.ajax({
		type:'GET',
		url:'./tct_data',
		data:{
		},
		dataType:'json',
		success:function(data){
			console.log(data);
			
			$.each(data,function(index,element){
				var status = "<button><span>"+element.ticket_status+"</span></button>";
				$("#example tbody").append( "<tr>"
					+"<td>"+element.tct_no+"</td>"
					+"<td>"+element.tct_no+"</td>"
					+"<td>"+element.created_at+"</td>"
					+"<td>"+element.client_name+"</td>"
					+"<td>"+element.branch+"</td>"
					+"<td>"+element.pop_name+"</td>"
					+"<td>"+element.device_name+"</td>"
					+"<td>"+element.sw_port+"</td>"
					+"<td>"+element.priority+"</td>"
					+"<td>"+element.category+"</td>"
					+"<td>"+element.sub_category+"</td>"
					+"<td>"+element.description+"</td>"
					+"<td>"+element.created_by+"</td>"
					+"<td>"+status+"</td>"
					+"<td>"+status+"</td>"
					+"</tr>"

				);

			});	
		
			$("#example").dataTable({
				scrollX:        true,
                scrollCollapse: true,
                paging:         true,
                fixedColumns:   {
                    leftColumns: 3,
                    rightColumns: 0
                },
                "columnDefs": [
		            { "visible": false, "targets": 0 }
		        ],
		        "order": [[ 1, 'asc' ]],
		        "displayLength": 25,
		        "drawCallback": function ( settings ) {
		            var api = this.api();
		            var rows = api.rows( {page:'current'} ).nodes();
		            var last=null;
		 
		            api.column(0, {page:'current'} ).data().each( function ( group, i ) {
		                if ( last !== group ) {
		                    $(rows).eq( i ).before(
		                        '<tr class="group"><td colspan="14"><b style=\"color:green\">'+group+'</b></td></tr>'
		                    );
		 
		                    last = group;
		                }
		            } );
		        }
			});
			
		}

	});

}







