        $("a.ex_clients").on("click", function(e) {
            e.preventDefault();

            // $("div#myModal").empty();
            loadClientName();
            $('#myModal').modal('show');

        });

        function loadClientName(){
          i=0;
          $("#clientList").show();
            $.ajax({ 
                type: 'GET', 
                url: './loadclientdata',
                data: {
                    
                }, 
                dataType: 'json',
                success: function (data) {
                    
                    $("#tablelist2 thead").empty();
                    $("#tablelist2 tbody").empty();
                    $("#tablelist2 thead").append("<tr>"
                      +"<th>"+'ID'+"</th>"
                      +"<th>"+'Name'+"</th>"
                      +"<th>"+'Service Name'+"</th>"
                      +"<th>"+'Address'+"</th>"
                      +"<th>"+'Select'+"</th>"
                      +"</tr>"
                    );
                    $.each(data, function(index, element) {
                        i++;
                        $("#tablelist2 tbody").append("<tr>"
                        +"<td>"+ element.id +"</td>"
                        +"<td>"+ element.client_name +"</td>"
                        +"<td>"+ element.service_name +"</td>"
                        +"<td>"+ element.address +"</td>"
                        +"<td>"+ "<button class=\"btn btn-success\" onclick=\"selectClient('"+element.id+"');\">Select</button>"+"</td>"
                        +"</tr>");
                        
                        
                    });
                   
                }
            });
        }

        function selectClient(id) {
            // alert(id);
            var customer_id = id;
            var token = "<?php echo csrf_token(); ?>";
            // console.log(customer_id);
            $("#myModal").modal('hide');

            $.ajax({
                type: "GET",
                url: './get_selected_client_data',
                data: {
                    _token: token,
                    customer_id: customer_id
                },
                success: function(data) {
                    console.log(data);
                    $("#data_advice_no").val(data[0].advice_no);
                    $("#data_client_name").val(data[0].client_name);
                    $("#data_address").val(data[0].address);
                }
            });
        }