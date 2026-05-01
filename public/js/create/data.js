        // file upload data primary
        $(document).on('change', '#data_file', function() {
            var property = document.getElementById("data_file").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['gif', 'png', 'jpg', 'jpeg']) == -1) {
                alert("Invalid file");
                return false;
            }
            var image_size = property.size;
            if(image_size > 2000000) {
                alert("File size is very big");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: data_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upload_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upload_file").html(data.data_view_file);
                        $("#attachment").val(data.data_file_name);

                        // additional code

                        $("a.remove_data_file_upload").on("click", function(e) {
                            e.preventDefault();
                            var file_link = $(this).data('filedata');
                            // alert(file_link);
                            // alert(token);
                            
                            $.ajax({
                                url: remove_int_file_upload,
                                method: "POST",
                                data: {
                                    _token: token,
                                    file_link: file_link
                                },
                                beforeSend: function() {
                                    $("#upload_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upload_file").html("");
                                    $("#attachment").val("");
                                    $("#data_file").val("");
                                    alert(data);
                                }
                            });

                        });

                        // end additional code

                    }
                });
            }
        });
        // file upload data redundant
        $(document).on('change', '#data_file_2', function() {
            var property = document.getElementById("data_file_2").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['gif', 'png', 'jpg', 'jpeg']) == -1) {
                alert("Invalid file");
                return false;
            }
            var image_size = property.size;
            if(image_size > 2000000) {
                alert("File size is very big");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: data_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upload_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upload_file_2").html(data.data_view_file);
                        $("#rdn_attachment").val(data.data_file_name);

                        // additional code

                        $("a.remove_data_file_upload").on("click", function(e) {
                            e.preventDefault();
                            var file_link = $(this).data('filedata');
                            // alert(file_link);
                            // alert(token);
                            
                            $.ajax({
                                url: remove_int_file_upload,
                                method: "POST",
                                data: {
                                    _token: token,
                                    file_link: file_link
                                },
                                beforeSend: function() {
                                    $("#upload_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upload_file_2").html("");
                                    $("#rdn_attachment").val("");
                                    $("#data_file_2").val("");
                                    alert(data);
                                }
                            });

                        });

                        // end additional code

                    }
                });
            }
        });
        // end data file upload -----------------------------
		
        // cfg file upload for data primary -----------------------------------------------
        $(document).on('change', '#data_cfg_file', function() {
            var property = document.getElementById("data_cfg_file").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file");
                $('#data_cfg_file').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#data_cfg_file').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: data_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upload_cfg_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upload_cfg_file").html(data.data_view_file);
                        $("#data_cfg_attachment").val(data.data_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_data_cfg_upload").on("click", function(e) {
                            e.preventDefault();
                            var file_link = $(this).data('filedata');
                            // alert(file_link);
                            // alert(token);
                            
                            $.ajax({
                                url: remove_int_file_upload,
                                method: "POST",
                                data: {
                                    _token: token,
                                    file_link: file_link
                                },
                                beforeSend: function() {
                                    $("#upload_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upload_cfg_file").html("");
                                    $("#data_cfg_attachment").val("");
                                    $("#data_cfg_file").val("");
                                    alert(data);
                                }
                            });

                        });

                        // end additional code

                    }
                });
            }
        });
        // cfg file upload for data redundant
        $(document).on('change', '#data_cfg_file_2', function() {
            var property = document.getElementById("data_cfg_file_2").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file");
                $('#data_cfg_file_2').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#data_cfg_file_2').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: data_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upload_cfg_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upload_cfg_file_2").html(data.data_view_file);
                        $("#data_cfg_attachment_2").val(data.data_file_name);
                        // console.log(data);

                        // additional code

                        $("a.remove_data_cfg_upload").on("click", function(e) {
                            e.preventDefault();
                            var file_link = $(this).data('filedata');
                            // alert(file_link);
                            // alert(token);
                            
                            $.ajax({
                                url: remove_int_file_upload,
                                method: "POST",
                                data: {
                                    _token: token,
                                    file_link: file_link
                                },
                                beforeSend: function() {
                                    $("#upload_cfg_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upload_cfg_file_2").html("");
                                    $("#data_cfg_attachment_2").val("");
                                    $("#data_cfg_file_2").val("");
                                    alert(data);
                                }
                            });

                        });

                        // end additional code

                    }
                });
            }
        });
        // end cfg file -------------------------------------------------------------------
		
        // add remove option at fusion phase in data form for primary ---------------------
        $('#add_product').on( 'click', function(e){
            e.preventDefault();
            $(".product_price_new").clone(true).insertAfter("#my-id").attr('class', 'prodcut_price');
        });

        $("#remove_product").click(function(e) {
            e.preventDefault();
            $(".prodcut_price").last().remove();
        });
        // add remove option at fusion phase in data form for redundant
        $('#add_product_2').on( 'click', function(e){
            e.preventDefault();
            $(".product_price_new_2").clone(true).insertAfter("#my-id-2").attr('class', 'prodcut_price_2');
        });

        $("#remove_product_2").click(function(e) {
            e.preventDefault();
            $(".prodcut_price_2").last().remove();
        });
        // end add remove --------------------------------------------------------------------
		
        // use this function later
        /*$("#data_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Radio') {
                $(".radio_slave_ip_field").show();
                $(".radio_master_ip_field").show();
            }
            else {
                $(".radio_slave_ip_field").hide();
                $(".radio_master_ip_field").hide();
            }
        });*/

        // function for when link type change
        $("#pri_data_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".pri_layer_1_fields").slideDown(700);
                $(".data_pri_field").slideUp(700);
            }
            else {
                $(".pri_layer_1_fields").slideUp(700);
                $(".data_pri_field").slideDown(700);
            }
        });
        $("#rdn_data_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".rdn_layer_1_fields").slideDown(700);
                $(".data_rdn_field").slideUp(700);
            }
            else {
                $(".rdn_layer_1_fields").slideUp(700);
                $(".data_rdn_field").slideDown(700);
            }
        });

        // hide show functionality for use existing fibar
        $(".data_pri_existing_fiber").on('change', function() {
            var details_val = $(this).val();
            // alert(details_val);
            
            if(details_val == "Yes" || details_val == "Other") {
                $("#data_existing_fibar_1").slideDown();
            }
            else {
                $("#data_existing_fibar_1").slideUp();
            }
        });

        $(".data_rdn_existing_fiber").on('change', function() {
            var details_val = $(this).val();
            // alert(details_val);
            
            if(details_val == "Yes" || details_val == "Other") {
                $("#data_existing_fibar_2").slideDown();
            }
            else {
                $("#data_existing_fibar_2").slideUp();
            }
        });
        // -- end hide show functionality


        $(".pop_name").on("change", function() {
            var pop_name = $(this).val();
            //var token = "<?php echo csrf_token(); ?>";
            var url = pop_wise_device_name;

            $.ajax({
                type: "POST",
                url: url,
                data: {
                    _token: token,
                    pop_name: pop_name
                },
                success: function(data) {
                    // console.log(data);
                    $(".device_name").html(data);
                }
            });
        });

        $(".rdn_pop_name").on("change", function() {
            var pop_name = $(this).val();
            //var token = "<?php echo csrf_token(); ?>";
            var url = pop_wise_device_name;

            $.ajax({
                type: "POST",
                url: url,
                data: {
                    _token: token,
                    pop_name: pop_name
                },
                success: function(data) {
                    // console.log(data);
                    $(".rdn_device_name").html(data);
                }
            });
        });
		
        /****************** Primary Phase Data Submission ****************/
        $("#data-primary-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Submitted");

            var service_id = $("#service_type option:selected").attr("data-service");
            var data_date = $("#data_date").val();
            var data_advice_no = $("#data_advice_no").val();
            var data_client_name = $("#data_client_name").val();
            var data_area_code = $("#data_area_code").val();
            var data_service = $("#data_service").val();
            
            var data_ert = $("#data_ert").val();
            var data_branch = $("#data_branch").val();
            var data_address = $("#data_address").val();
            var data_imp_supervisor = $("#data_imp_supervisor").val();
            var data_design_supervisor = $("#data_design_supervisor").val();
            var data_assign = $("#data_assign").val();
            var data_marketing_person = $("#data_marketing_person").val();
            var data_contact_1 = $("#data_contact_1").val();
            var data_contact_2 = $("#data_contact_2").val();
            var data_contact_3 = $("#data_contact_3").val();
            var data_contact_4 = $("#data_contact_4").val();
            var data_contact_5 = $("#data_contact_5").val();
            var data_contact_6 = $("#data_contact_6").val();
            var data_phone_1 = $("#data_phone_1").val();
            var data_phone_2 = $("#data_phone_2").val();
            var data_phone_3 = $("#data_phone_3").val();
            var data_phone_4 = $("#data_phone_4").val();
            var data_phone_5 = $("#data_phone_5").val();
            var data_phone_6 = $("#data_phone_6").val();
            var data_email_1 = $("#data_email_1").val();
            var data_email_2 = $("#data_email_2").val();
            var data_email_3 = $("#data_email_3").val();
            var data_email_4 = $("#data_email_4").val();
            var data_email_5 = $("#data_email_5").val();
            var data_email_6 = $("#data_email_6").val();
            var data_stage_primary = $("input[type='checkbox'][name='data_stage_primary']:checked").val();
            data_stage_primary = (data_stage_primary) ? data_stage_primary : "-1";
            var data_primary_contact = $("input[type='radio'][name='data_primary_contact']:checked").val();
            data_primary_contact = (data_primary_contact) ? data_primary_contact : "-1";
            var district = $(".district").val();

            //var token = "<?php echo csrf_token(); ?>";

            console.log(data_stage_primary);

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: data_primary_phase,
                data: {
                    _token: token,
                    service_id: service_id,
                    data_date: data_date,
                    data_advice_no: data_advice_no,
                    data_client_name: data_client_name,
                    data_area_code: data_area_code,
                    data_service: data_service,
                    
                    data_ert: data_ert,
                    data_branch: data_branch,
                    data_address: data_address,
                    data_imp_supervisor: data_imp_supervisor,
                    data_design_supervisor: data_design_supervisor,
                    data_assign: data_assign,
                    data_contact_1: data_contact_1,
                    data_contact_2: data_contact_2,
                    data_contact_3: data_contact_3,
                    data_contact_4: data_contact_4,
                    data_contact_5: data_contact_5,
                    data_contact_6: data_contact_6,
                    data_phone_1: data_phone_1,
                    data_phone_2: data_phone_2,
                    data_phone_3: data_phone_3,
                    data_phone_4: data_phone_4,
                    data_phone_5: data_phone_5,
                    data_phone_6: data_phone_6,
                    data_email_1: data_email_1,
                    data_email_2: data_email_2,
                    data_email_3: data_email_3,
                    data_email_4: data_email_4,
                    data_email_5: data_email_5,
                    data_email_6: data_email_6,
                    data_stage_primary: data_stage_primary,
                    data_marketing_person: data_marketing_person,
                    data_primary_contact: data_primary_contact,
                    district: district
                },
                success: function(data) {
                    console.log(data.last_insert_id);
                    $("#last_id").val(data.last_insert_id);
                    $("#service_data_id").val(data.service_data_id);

                    $(".modal-data").append("Data Inserted Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_1").removeClass('in').addClass('collapse');
                        $("#collapse_3_2").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#data_btn_primary").prop("disabled", true);
                        $("#data_btn_design").prop("disabled", false);
                    });
                }
            });

        });


        /****************** Design Phase Data Submission ****************/
        $("#data-design-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Design Phase Submitted");

            // check ERT value
            if($("#data_design_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var service_data_id = $("#service_data_id").val();
            var attachment = $("#attachment").val();
            var pop_name = $(".pop_name").val();
            var device_name = $(".device_name").val();
            var data_pri_sw_port = $("#data_pri_sw_port").val();
            var data_pri_tx_rx_type = $("input[type='radio'][name='data_pri_tx_rx_type']:checked").val();
            var data_pri_fibar_plan = $("#data_pri_fibar_plan").val();
            var data_pri_existing_fiber = $("input[type='radio'][name='data_pri_existing_fiber']:checked").val();
            var data_pri_existing_fibar_details = $("#data_pri_existing_fibar_details").val();
            var data_pri_implement_as_design = $("input[type='radio'][name='data_pri_implement_as_design']:checked").val();
            var data_pri_design_etr = $("#data_pri_design_etr").val();
            var data_pri_design_assign = $("#data_pri_design_assign").val();
            var data_pri_design_remarks = $("#data_pri_design_remarks").val();
            
            var rdn_attachment = $("#rdn_attachment").val();
            var rdn_pop_name = $(".rdn_pop_name").val();
            var rdn_device_name = $(".rdn_device_name").val();
            var data_rdn_sw_port = $("#data_rdn_sw_port").val();
            var data_rdn_tx_rx_type = $("input[type='radio'][name='data_rdn_tx_rx_type']:checked").val();
            var data_rdn_fibar_plan = $("#data_rdn_fibar_plan").val();
            var data_rdn_existing_fiber = $("input[type='radio'][name='data_rdn_existing_fiber']:checked").val();
            var data_rdn_existing_fibar_details = $("#data_rdn_existing_fibar_details").val();
            var data_rdn_implement_as_design = $("input[type='radio'][name='data_rdn_implement_as_design']:checked").val();
            var data_rdn_design_etr = $("#data_rdn_design_etr").val();
            var data_rdn_design_assign = $("#data_rdn_design_assign").val();
            var data_rdn_design_remarks = $("#data_rdn_design_remarks").val();

            // sw ip
            var data_pri_sw_ip = $("#data_pop_name").find(':selected').attr('data-pri-ip');
            var data_rdn_sw_ip = $("#data_rdn_pop_name").find(':selected').attr('data-rdn-ip');


            var data_stage_design = $("input[type='checkbox'][name='data_stage_design']:checked").val();
            data_stage_design = (data_stage_design) ? data_stage_design : "-1";
            var customer_id = $("#last_id").val();
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: data_design_phase,
                data: {
                    _token: token,

                    data_pri_sw_ip: data_pri_sw_ip,
                    data_rdn_sw_ip: data_rdn_sw_ip,

                    service_id: service_id,
                    service_data_id: service_data_id,
                    pop_name: pop_name,
                    device_name: device_name,
                    data_pri_sw_port: data_pri_sw_port,
                    data_pri_tx_rx_type: data_pri_tx_rx_type,
                    data_pri_fibar_plan: data_pri_fibar_plan,
                    data_pri_existing_fiber: data_pri_existing_fiber,
                    data_pri_existing_fibar_details: data_pri_existing_fibar_details,
                    data_pri_implement_as_design: data_pri_implement_as_design,
                    data_pri_design_etr: data_pri_design_etr,
                    data_pri_design_assign: data_pri_design_assign,
                    data_pri_design_remarks: data_pri_design_remarks,

                    rdn_pop_name: rdn_pop_name,
                    rdn_device_name: rdn_device_name,
                    data_rdn_sw_port: data_rdn_sw_port,
                    data_rdn_tx_rx_type: data_rdn_tx_rx_type,
                    data_rdn_fibar_plan: data_rdn_fibar_plan,
                    data_rdn_existing_fiber: data_rdn_existing_fiber,
                    data_rdn_existing_fibar_details: data_rdn_existing_fibar_details,
                    data_rdn_implement_as_design: data_rdn_implement_as_design,
                    data_rdn_design_etr: data_rdn_design_etr,
                    data_rdn_design_assign: data_rdn_design_assign,
                    data_rdn_design_remarks: data_rdn_design_remarks,

                    customer_id: customer_id,
                    data_stage_design: data_stage_design,
                    attachment: attachment,
                    rdn_attachment: rdn_attachment

                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        /*$("[href='#tab_6_2']").parent().removeClass('active');
                        $("div#tab_6_2").removeClass('active');
                        $("div#tab_6_2").addClass('fade');

                        $("[href='#tab_6_3']").parent().addClass('active');
                        $("div#tab_6_3").addClass('active');
                        $("div#tab_6_3").removeClass('fade');*/

                        $("#collapse_3_2").removeClass('in').addClass('collapse');
                        $("#collapse_3_3").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#data_btn_design").prop("disabled", true);
                        $("#data_btn_cable").removeAttr("disabled", false);

                    });
                }
            });

        });


        /****************** Cable Work Data Submission ****************/
        $("#data-cable-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Cable Phase Submitted");

            // check ERT value
            /*if($("#data_cable_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var service_data_id = $("#service_data_id").val();
            var data_pri_fiber_core = $("#data_pri_fiber_core").val();
            var data_pri_core_length = $("#data_pri_core_length").val();
            var data_pri_cable_reading = $("#data_pri_cable_reading").val();
            var data_pri_cable_work_ert = $("#data_pri_cable_work_ert").val();
            var data_pri_cable_work_done_by = $("#data_pri_cable_work_done_by").val();
            var data_pri_supervised_by = $("#data_pri_supervised_by").val();
            var data_pri_cable_work_assign = $("#data_pri_cable_work_assign").val();

            var data_rdn_fiber_core = $("#data_rdn_fiber_core").val();
            var data_rdn_core_length = $("#data_rdn_core_length").val();
            var data_rdn_cable_reading = $("#data_rdn_cable_reading").val();
            var data_rdn_cable_work_ert = $("#data_rdn_cable_work_ert").val();
            var data_rdn_cable_work_done_by = $("#data_rdn_cable_work_done_by").val();
            var data_rdn_supervised_by = $("#data_rdn_supervised_by").val();
            var data_rdn_cable_work_assign = $("#data_rdn_cable_work_assign").val();

            var customer_id = $("#last_id").val();
            var data_stage_cable = $("input[type='checkbox'][name='data_stage_cable']:checked").val();
            data_stage_cable = (data_stage_cable) ? data_stage_cable : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: data_cable_phase,
                data: {
                    _token: token,
                    service_id: service_id,
                    service_data_id: service_data_id,
                    data_pri_fiber_core: data_pri_fiber_core,
                    data_pri_core_length: data_pri_core_length,
                    data_pri_cable_reading: data_pri_cable_reading,
                    data_pri_cable_work_ert: data_pri_cable_work_ert,
                    data_pri_cable_work_done_by: data_pri_cable_work_done_by,
                    data_pri_supervised_by: data_pri_supervised_by,
                    data_pri_cable_work_assign: data_pri_cable_work_assign,

                    data_rdn_fiber_core: data_rdn_fiber_core,
                    data_rdn_core_length: data_rdn_core_length,
                    data_rdn_cable_reading: data_rdn_cable_reading,
                    data_rdn_cable_work_ert: data_rdn_cable_work_ert,
                    data_rdn_cable_work_done_by: data_rdn_cable_work_done_by,
                    data_rdn_supervised_by: data_rdn_supervised_by,
                    data_rdn_cable_work_assign: data_rdn_cable_work_assign,

                    data_stage_cable: data_stage_cable,
                    customer_id: customer_id

                },
                success: function(data) {
                    // console.log(data.last_insert_id);
                    // $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        /*$("[href='#tab_6_3']").parent().removeClass('active');
                        $("div#tab_6_3").removeClass('active');
                        $("div#tab_6_3").addClass('fade');

                        $("[href='#tab_6_4']").parent().addClass('active');
                        $("div#tab_6_4").addClass('active');
                        $("div#tab_6_4").removeClass('fade');*/

                        $("#collapse_3_3").removeClass('in').addClass('collapse');
                        $("#collapse_3_4").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#data_btn_cable").prop("disabled", true);
                        $("#data_btn_fusion").removeAttr("disabled", false);
                    });
                }
            });

        });


        /****************** Fusion Work Data Submission ****************/

        $("input[type='radio'][name='data_pri_dist_boom_cable']").on("change", function() {
            if($("input[type='radio'][name='data_pri_dist_boom_cable']:checked").val() == 'Yes') {
                $("#data_pri_dist_boom_cable_details").slideDown();
            }
            else {
                $("#data_pri_dist_boom_cable_details").slideUp();
            }
        });
        $("input[type='radio'][name='data_rdn_dist_boom_cable']").on("change", function() {
            if($("input[type='radio'][name='data_rdn_dist_boom_cable']:checked").val() == 'Yes') {
                $("#data_rdn_dist_boom_cable_details").slideDown();
            }
            else {
                $("#data_rdn_dist_boom_cable_details").slideUp();
            }
        });

        $("#data-fusion-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            /*if($("#data_fusion_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var service_data_id = $("#service_data_id").val();
            var data_pri_fpc_tag = $("input[type='radio'][name='data_pri_fpc_tag']:checked").val();
            var data_pri_utp_tag = $("input[type='radio'][name='data_pri_utp_tag']:checked").val();
            var data_pri_ifc_nos = $("#data_pri_ifc_nos").val();
            var data_pri_dist_boom_cable = $("input[type='radio'][name='data_pri_dist_boom_cable']:checked").val();
            var data_pri_dbx_fusion_by = $("#data_pri_dbx_fusion_by").val();
            var data_pri_cp_fusion_by = $("#data_pri_cp_fusion_by").val();
            var data_pri_other_fusion_by = $("#data_pri_other_fusion_by").val();
            var data_pri_fusion_work_ert = $("#data_pri_fusion_work_ert").val();
            var data_pri_fusion_imp_supervisior = $("#data_pri_fusion_imp_supervisior").val();
            var data_pri_fusion_tec_supervisor = $("#data_pri_fusion_tec_supervisor").val();
            var data_pri_fusion_work_assign = $("#data_pri_fusion_work_assign").val();
            var data_pri_dist_boom_cable_details = $("#data_pri_dist_boom_cable_details").val();
            var device_name = $(".data_device_name_1").map(function() {
                return $(this).val();
            });
            var data_device_name_1 = (device_name[0]) ? device_name[0] : "";
            var data_device_name_2 = (device_name[1]) ? device_name[1] : "";
            var data_device_name_3 = (device_name[2]) ? device_name[2] : "";
            var data_device_name_4 = (device_name[3]) ? device_name[3] : "";
            var model_name = $(".data_device_model_1").map(function() {
                return $(this).val();
            });
            var data_device_model_1 = (model_name[0]) ? model_name[0] : "";
            var data_device_model_2 = (model_name[1]) ? model_name[1] : "";
            var data_device_model_3 = (model_name[2]) ? model_name[2] : "";
            var data_device_model_4 = (model_name[3]) ? model_name[3] : "";

            var data_rdn_fpc_tag = $("input[type='radio'][name='data_rdn_fpc_tag']:checked").val();
            var data_rdn_utp_tag = $("input[type='radio'][name='data_rdn_utp_tag']:checked").val();
            var data_rdn_ifc_nos = $("#data_rdn_ifc_nos").val();
            var data_rdn_dist_boom_cable = $("input[type='radio'][name='data_rdn_dist_boom_cable']:checked").val();
            var data_rdn_dbx_fusion_by = $("#data_rdn_dbx_fusion_by").val();
            var data_rdn_cp_fusion_by = $("#data_rdn_cp_fusion_by").val();
            var data_rdn_other_fusion_by = $("#data_rdn_other_fusion_by").val();
            var data_rdn_fusion_work_ert = $("#data_rdn_fusion_work_ert").val();
            var data_rdn_fusion_imp_supervisior = $("#data_rdn_fusion_imp_supervisior").val();
            var data_rdn_fusion_tec_supervisor = $("#data_rdn_fusion_tec_supervisor").val();
            var data_rdn_fusion_work_assign = $("#data_rdn_fusion_work_assign").val();
            var data_rdn_dist_boom_cable_details = $("#data_rdn_dist_boom_cable_details").val();
            var device_name_2 = $(".data_device_name_2").map(function() {
                return $(this).val();
            });
            var data_device_name_5 = (device_name_2[0]) ? device_name_2[0] : "";
            var data_device_name_6 = (device_name_2[1]) ? device_name_2[1] : "";
            var data_device_name_7 = (device_name_2[2]) ? device_name_2[2] : "";
            var data_device_name_8 = (device_name_2[3]) ? device_name_2[3] : "";
            var model_name_2 = $(".data_device_model_2").map(function() {
                return $(this).val();
            });
            var data_device_model_5 = (model_name_2[0]) ? model_name_2[0] : "";
            var data_device_model_6 = (model_name_2[1]) ? model_name_2[1] : "";
            var data_device_model_7 = (model_name_2[2]) ? model_name_2[2] : "";
            var data_device_model_8 = (model_name_2[3]) ? model_name_2[3] : "";

            var customer_id = $("#last_id").val();
            var data_stage_fusion = $("input[type='checkbox'][name='data_stage_fusion']:checked").val();
            data_stage_fusion = (data_stage_fusion) ? data_stage_fusion : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: data_fusion_phase,
                data: {
                    _token: token,
                    service_id: service_id,
                    service_data_id: service_data_id,
                    data_pri_fpc_tag: data_pri_fpc_tag,
                    data_pri_utp_tag: data_pri_utp_tag,
                    data_pri_ifc_nos: data_pri_ifc_nos,
                    data_pri_dist_boom_cable: data_pri_dist_boom_cable,
                    data_pri_dbx_fusion_by: data_pri_dbx_fusion_by,
                    data_pri_cp_fusion_by: data_pri_cp_fusion_by,
                    data_pri_other_fusion_by: data_pri_other_fusion_by,
                    data_pri_fusion_work_ert: data_pri_fusion_work_ert,
                    data_pri_fusion_imp_supervisior: data_pri_fusion_imp_supervisior,
                    data_pri_fusion_tec_supervisor: data_pri_fusion_tec_supervisor,
                    data_pri_fusion_work_assign: data_pri_fusion_work_assign,
                    data_pri_dist_boom_cable_details: data_pri_dist_boom_cable_details,
                    data_device_name_1: data_device_name_1,
                    data_device_name_2: data_device_name_2,
                    data_device_name_3: data_device_name_3,
                    data_device_name_4: data_device_name_4,
                    data_device_model_1: data_device_model_1,
                    data_device_model_2: data_device_model_2,
                    data_device_model_3: data_device_model_3,
                    data_device_model_4: data_device_model_4,

                    data_rdn_fpc_tag: data_rdn_fpc_tag,
                    data_rdn_utp_tag: data_rdn_utp_tag,
                    data_rdn_ifc_nos: data_rdn_ifc_nos,
                    data_rdn_dist_boom_cable: data_rdn_dist_boom_cable,
                    data_rdn_dbx_fusion_by: data_rdn_dbx_fusion_by,
                    data_rdn_cp_fusion_by: data_rdn_cp_fusion_by,
                    data_rdn_other_fusion_by: data_rdn_other_fusion_by,
                    data_rdn_fusion_work_ert: data_rdn_fusion_work_ert,
                    data_rdn_fusion_imp_supervisior: data_rdn_fusion_imp_supervisior,
                    data_rdn_fusion_tec_supervisor: data_rdn_fusion_tec_supervisor,
                    data_rdn_fusion_work_assign: data_rdn_fusion_work_assign,
                    data_rdn_dist_boom_cable_details: data_rdn_dist_boom_cable_details,
                    data_device_name_5: data_device_name_5,
                    data_device_name_6: data_device_name_6,
                    data_device_name_7: data_device_name_7,
                    data_device_name_8: data_device_name_8,
                    data_device_model_5: data_device_model_5,
                    data_device_model_6: data_device_model_6,
                    data_device_model_7: data_device_model_7,
                    data_device_model_8: data_device_model_8,

                    data_stage_fusion: data_stage_fusion,
                    customer_id: customer_id

                },
                success: function(data) {
                    // console.log(data.last_insert_id);
                    // $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        /*$("[href='#tab_6_4']").parent().removeClass('active');
                        $("div#tab_6_4").removeClass('active');
                        $("div#tab_6_4").addClass('fade');

                        $("[href='#tab_6_5']").parent().addClass('active');
                        $("div#tab_6_5").addClass('active');
                        $("div#tab_6_5").removeClass('fade');*/

                        $("#collapse_3_4").removeClass('in').addClass('collapse');
                        $("#collapse_3_5").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#data_btn_fusion").prop("disabled", true);
                        $("#data_btn_link").removeAttr("disabled", false);
                    });
                }
            });

        });


        /****************** Link Information Data Submission ****************/
        $("input[type='checkbox'][name='data_pri_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='data_pri_link_monitoring']:checked").val()) {
                $("#schedule-days").slideDown();
            }
            else {
                $("#schedule-days").slideUp();
            }
        });
        $("input[type='checkbox'][name='data_rdn_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='data_rdn_link_monitoring']:checked").val()) {
                $("#schedule-days-2").slideDown();
            }
            else {
                $("#schedule-days-2").slideUp();
            }
        });

        $("#data-link-phase").on('submit', function(e) {
            e.preventDefault();

            // check ERT value
            if($("#data_link_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var service_data_id = $("#service_data_id").val();
            var data_cfg_attachment = $("#data_cfg_attachment").val();
            var data_pri_ip = $("#data_pri_ip").val();
            var data_pri_sm = $("#data_pri_sm").val();
            var data_pri_gw = $("#data_pri_gw").val();
            var data_pri_valid_id = $("#data_pri_valid_id").val();
            var data_pri_bw = $("#data_pri_bw").val();
            var data_pri_routed_ip = $("#data_pri_routed_ip").val();
            var data_pri_cp_ip = $("#data_pri_cp_ip").val();
            var data_pri_radio_slave_ip = $("#data_pri_radio_slave_ip").val();
            var data_pri_radio_master_ip = $("#data_pri_radio_master_ip").val();
            var data_pri_host_group = $("#data_pri_host_group").val();
            var data_pri_monitoring_ip = $("#data_pri_monitoring_ip").val();
            var data_pri_link_work_assign = $("#data_pri_link_work_assign").val();
            var data_pri_link_imp_supervisor = $("#data_pri_link_imp_supervisor").val();
            var data_pri_link_work_ert = $("#data_pri_link_work_ert").val();
            var data_pri_link_tec_supervisor = $("#data_pri_link_tec_supervisor").val();
            var data_pri_link_remarks = $("#data_pri_link_remarks").val();
            var data_pri_ac_status = $("#data_pri_ac_status").val();
            var data_pri_signature_tec = $("#data_pri_signature_tec").val();
            var data_pri_signature_imp = $("#data_pri_signature_imp").val();
            var data_pri_link_work_assign_2 = $("#data_pri_link_work_assign_2").val();
            var data_pri_commissioning_date = $("#data_pri_commissioning_date").val();
            var data_pri_signature_design = $("#data_pri_signature_design").val();
            var data_pri_signature_unit_head = $("#data_pri_signature_unit_head").val();
            var data_pri_link_monitoring = $("input[type='checkbox'][name='data_pri_link_monitoring']:checked").val();
            data_pri_link_monitoring = (data_pri_link_monitoring) ? data_pri_link_monitoring : "-1";
            if(data_pri_link_monitoring != '-1') {
                var pri_sch_sat_from = $(".pri_sch_sat_from").val();
                var pri_sch_sun_from = $(".pri_sch_sun_from").val();
                var pri_sch_mon_from = $(".pri_sch_mon_from").val();
                var pri_sch_tue_from = $(".pri_sch_tue_from").val();
                var pri_sch_wed_from = $(".pri_sch_wed_from").val();
                var pri_sch_thu_from = $(".pri_sch_thu_from").val();
                var pri_sch_fri_from = $(".pri_sch_fri_from").val();

                var pri_sch_sat_to = $(".pri_sch_sat_to").val();
                var pri_sch_sun_to = $(".pri_sch_sun_to").val();
                var pri_sch_mon_to = $(".pri_sch_mon_to").val();
                var pri_sch_tue_to = $(".pri_sch_tue_to").val();
                var pri_sch_wed_to = $(".pri_sch_wed_to").val();
                var pri_sch_thu_to = $(".pri_sch_thu_to").val();
                var pri_sch_fri_to = $(".pri_sch_fri_to").val();
            }
            else {
                var pri_sch_sat_from = "";
                var pri_sch_sun_from = "";
                var pri_sch_mon_from = "";
                var pri_sch_tue_from = "";
                var pri_sch_wed_from = "";
                var pri_sch_thu_from = "";
                var pri_sch_fri_from = "";

                var pri_sch_sat_to = "";
                var pri_sch_sun_to = "";
                var pri_sch_mon_to = "";
                var pri_sch_tue_to = "";
                var pri_sch_wed_to = "";
                var pri_sch_thu_to = "";
                var pri_sch_fri_to = "";
            }

            var data_cfg_attachment_2 = $("#data_cfg_attachment_2").val();
            var data_rdn_ip = $("#data_rdn_ip").val();
            var data_rdn_sm = $("#data_rdn_sm").val();
            var data_rdn_gw = $("#data_rdn_gw").val();
            var data_rdn_valid_id = $("#data_rdn_valid_id").val();
            var data_rdn_bw = $("#data_rdn_bw").val();
            var data_rdn_routed_ip = $("#data_rdn_routed_ip").val();
            var data_rdn_cp_ip = $("#data_rdn_cp_ip").val();
            var data_rdn_radio_slave_ip = $("#data_rdn_radio_slave_ip").val();
            var data_rdn_radio_master_ip = $("#data_rdn_radio_master_ip").val();
            var data_rdn_host_group = $("#data_rdn_host_group").val();
            var data_rdn_monitoring_ip = $("#data_rdn_monitoring_ip").val();
            var data_rdn_link_work_assign = $("#data_rdn_link_work_assign").val();
            var data_rdn_link_imp_supervisor = $("#data_rdn_link_imp_supervisor").val();
            var data_rdn_link_work_ert = $("#data_rdn_link_work_ert").val();
            var data_rdn_link_tec_supervisor = $("#data_rdn_link_tec_supervisor").val();
            var data_rdn_link_remarks = $("#data_rdn_link_remarks").val();
            var data_rdn_ac_status = $("#data_rdn_ac_status").val();
            var data_rdn_signature_tec = $("#data_rdn_signature_tec").val();
            var data_rdn_signature_imp = $("#data_rdn_signature_imp").val();
            var data_rdn_link_work_assign_2 = $("#data_rdn_link_work_assign_2").val();
            var data_rdn_commissioning_date = $("#data_rdn_commissioning_date").val();
            var data_rdn_signature_design = $("#data_rdn_signature_design").val();
            var data_rdn_signature_unit_head = $("#data_rdn_signature_unit_head").val();
            var data_rdn_link_monitoring = $("input[type='checkbox'][name='data_rdn_link_monitoring']:checked").val();
            data_rdn_link_monitoring = (data_rdn_link_monitoring) ? data_rdn_link_monitoring : "-1";
            if(data_rdn_link_monitoring != '-1') {
                var rdn_sch_sat_from = $(".rdn_sch_sat_from").val();
                var rdn_sch_sun_from = $(".rdn_sch_sun_from").val();
                var rdn_sch_mon_from = $(".rdn_sch_mon_from").val();
                var rdn_sch_tue_from = $(".rdn_sch_tue_from").val();
                var rdn_sch_wed_from = $(".rdn_sch_wed_from").val();
                var rdn_sch_thu_from = $(".rdn_sch_thu_from").val();
                var rdn_sch_fri_from = $(".rdn_sch_fri_from").val();

                var rdn_sch_sat_to = $(".rdn_sch_sat_to").val();
                var rdn_sch_sun_to = $(".rdn_sch_sun_to").val();
                var rdn_sch_mon_to = $(".rdn_sch_mon_to").val();
                var rdn_sch_tue_to = $(".rdn_sch_tue_to").val();
                var rdn_sch_wed_to = $(".rdn_sch_wed_to").val();
                var rdn_sch_thu_to = $(".rdn_sch_thu_to").val();
                var rdn_sch_fri_to = $(".rdn_sch_fri_to").val();
            }
            else {
                var rdn_sch_sat_from = "";
                var rdn_sch_sun_from = "";
                var rdn_sch_mon_from = "";
                var rdn_sch_tue_from = "";
                var rdn_sch_wed_from = "";
                var rdn_sch_thu_from = "";
                var rdn_sch_fri_from = "";

                var rdn_sch_sat_to = "";
                var rdn_sch_sun_to = "";
                var rdn_sch_mon_to = "";
                var rdn_sch_tue_to = "";
                var rdn_sch_wed_to = "";
                var rdn_sch_thu_to = "";
                var rdn_sch_fri_to = "";
            }

            // changed link type data
            var pri_data_link_type = $("#pri_data_link_type").val();
            var rdn_data_link_type = $("#rdn_data_link_type").val();

            // bw type
            var data_pri_bw_type = $("#data_pri_bw_type").val();
            var data_rdn_bw_type = $("#data_rdn_bw_type").val();

            // new fields when layer_1 selected
            var data_pri_source_location = $("#data_pri_source_location").val();
            var data_pri_destination_location = $("#data_pri_destination_location").val();
            var data_pri_link_provider = $("#data_pri_link_provider").val();
            var data_rdn_source_location = $("#data_rdn_source_location").val();
            var data_rdn_destination_location = $("#data_rdn_destination_location").val();
            var data_rdn_link_provider = $("#data_rdn_link_provider").val();

            var customer_id = $("#last_id").val();
            var data_stage_link = $("input[type='checkbox'][name='data_stage_link']:checked").val();
            data_stage_link = (data_stage_link) ? data_stage_link : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: data_link_phase,
                data: {
                    _token: token,

                    pri_data_link_type: pri_data_link_type,
                    rdn_data_link_type: rdn_data_link_type,

                    data_pri_source_location: data_pri_source_location,
                    data_pri_destination_location: data_pri_destination_location,
                    data_pri_link_provider: data_pri_link_provider,
                    data_rdn_source_location: data_rdn_source_location,
                    data_rdn_destination_location: data_rdn_destination_location,
                    data_rdn_link_provider: data_rdn_link_provider,

                    data_pri_bw_type: data_pri_bw_type,
                    data_rdn_bw_type: data_rdn_bw_type,

                    service_id: service_id,
                    service_data_id: service_data_id,
                    customer_id: customer_id,
                    data_cfg_attachment: data_cfg_attachment,
                    data_pri_ip: data_pri_ip,
                    data_pri_sm: data_pri_sm,
                    data_pri_gw: data_pri_gw,
                    data_pri_valid_id: data_pri_valid_id,
                    data_pri_bw: data_pri_bw,
                    data_pri_routed_ip: data_pri_routed_ip,
                    data_pri_cp_ip: data_pri_cp_ip,
                    data_pri_radio_slave_ip: data_pri_radio_slave_ip,
                    data_pri_radio_master_ip: data_pri_radio_master_ip,
                    data_pri_host_group: data_pri_host_group,
                    data_pri_monitoring_ip: data_pri_monitoring_ip,
                    data_pri_link_work_assign: data_pri_link_work_assign,
                    data_pri_link_imp_supervisor: data_pri_link_imp_supervisor,
                    data_pri_link_work_ert: data_pri_link_work_ert,
                    data_pri_link_tec_supervisor: data_pri_link_tec_supervisor,
                    data_pri_link_remarks: data_pri_link_remarks,
                    data_pri_ac_status: data_pri_ac_status,
                    data_pri_signature_tec: data_pri_signature_tec,
                    data_pri_signature_imp: data_pri_signature_imp,
                    data_pri_link_work_assign_2: data_pri_link_work_assign_2,
                    data_pri_commissioning_date: data_pri_commissioning_date,
                    data_pri_signature_design: data_pri_signature_design,
                    data_pri_signature_unit_head: data_pri_signature_unit_head,
                    data_pri_link_monitoring: data_pri_link_monitoring,
                    pri_sch_sat_from: pri_sch_sat_from,
                    pri_sch_sun_from: pri_sch_sun_from,
                    pri_sch_mon_from: pri_sch_mon_from,
                    pri_sch_tue_from: pri_sch_tue_from,
                    pri_sch_wed_from: pri_sch_wed_from,
                    pri_sch_thu_from: pri_sch_thu_from,
                    pri_sch_fri_from: pri_sch_fri_from,
                    pri_sch_sat_to: pri_sch_sat_to,
                    pri_sch_sun_to: pri_sch_sun_to,
                    pri_sch_mon_to: pri_sch_mon_to,
                    pri_sch_tue_to: pri_sch_tue_to,
                    pri_sch_wed_to: pri_sch_wed_to,
                    pri_sch_thu_to: pri_sch_thu_to,
                    pri_sch_fri_to: pri_sch_fri_to,

                    data_cfg_attachment_2: data_cfg_attachment_2,
                    data_rdn_ip: data_rdn_ip,
                    data_rdn_sm: data_rdn_sm,
                    data_rdn_gw: data_rdn_gw,
                    data_rdn_valid_id: data_rdn_valid_id,
                    data_rdn_bw: data_rdn_bw,
                    data_rdn_routed_ip: data_rdn_routed_ip,
                    data_rdn_cp_ip: data_rdn_cp_ip,
                    data_rdn_radio_slave_ip: data_rdn_radio_slave_ip,
                    data_rdn_radio_master_ip: data_rdn_radio_master_ip,
                    data_rdn_host_group: data_rdn_host_group,
                    data_rdn_monitoring_ip: data_rdn_monitoring_ip,
                    data_rdn_link_work_assign: data_rdn_link_work_assign,
                    data_rdn_link_imp_supervisor: data_rdn_link_imp_supervisor,
                    data_rdn_link_work_ert: data_rdn_link_work_ert,
                    data_rdn_link_tec_supervisor: data_rdn_link_tec_supervisor,
                    data_rdn_link_remarks: data_rdn_link_remarks,
                    data_rdn_ac_status: data_rdn_ac_status,
                    data_rdn_signature_tec: data_rdn_signature_tec,
                    data_rdn_signature_imp: data_rdn_signature_imp,
                    data_rdn_link_work_assign_2: data_rdn_link_work_assign_2,
                    data_rdn_commissioning_date: data_rdn_commissioning_date,
                    data_rdn_signature_design: data_rdn_signature_design,
                    data_rdn_signature_unit_head: data_rdn_signature_unit_head,
                    data_rdn_link_monitoring: data_rdn_link_monitoring,
                    rdn_sch_sat_from: rdn_sch_sat_from,
                    rdn_sch_sun_from: rdn_sch_sun_from,
                    rdn_sch_mon_from: rdn_sch_mon_from,
                    rdn_sch_tue_from: rdn_sch_tue_from,
                    rdn_sch_wed_from: rdn_sch_wed_from,
                    rdn_sch_thu_from: rdn_sch_thu_from,
                    rdn_sch_fri_from: rdn_sch_fri_from,
                    rdn_sch_sat_to: rdn_sch_sat_to,
                    rdn_sch_sun_to: rdn_sch_sun_to,
                    rdn_sch_mon_to: rdn_sch_mon_to,
                    rdn_sch_tue_to: rdn_sch_tue_to,
                    rdn_sch_wed_to: rdn_sch_wed_to,
                    rdn_sch_thu_to: rdn_sch_thu_to,
                    rdn_sch_fri_to: rdn_sch_fri_to,

                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        window.location = './create-customer';
                    });
                }
            });

        });