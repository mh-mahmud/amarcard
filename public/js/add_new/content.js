        // file upload int primary
        $(document).on('change', '#content_file', function() {
            var property = document.getElementById("content_file").files[0];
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
                    url: content_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#content_upload_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#content_upload_file").html(data.data_view_file);
                        $("#content_attachment").val(data.data_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_content_file_upload").on("click", function(e) {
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
                                    $("#content_upload_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#content_upload_file").html("");
                                    $("#content_attachment").val("");
                                    $("#content_file").val("");
                                    alert(data);
                                }
                            });

                        });

                        // end additional code

                    }
                });
            }
        });
        // file upload int redundant
        $(document).on('change', '#content_file_2', function() {
            var property = document.getElementById("content_file_2").files[0];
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
                    url: content_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#content_upload_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#content_upload_file_2").html(data.data_view_file);
                        $("#content_rdn_attachment").val(data.data_file_name);

                        // additional code

                        $("a.remove_content_file_upload").on("click", function(e) {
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
                                    $("#content_upload_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#content_upload_file_2").html("");
                                    $("#content_rdn_attachment").val("");
                                    $("#content_file_2").val("");
                                    alert(data);
                                }
                            });

                        });

                        // end additional code

                    }
                });
            }
        });
        // end int file upload ------------------------------
		
        // cfg file upload for int primary ------------------------------------------------
        $(document).on('change', '#content_cfg_file', function() {
            
            var property = document.getElementById("content_cfg_file").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file for internet");
                $('#content_cfg_file').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#content_cfg_file').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: content_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#content_upload_cfg_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#content_upload_cfg_file").html(data.content_view_file);
                        $("#content_cfg_attachment").val(data.content_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_content_cfg_upload").on("click", function(e) {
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
                                    $("#content_upload_cfg_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#content_upload_cfg_file").html("");
                                    $("#content_cfg_attachment").val("");
                                    $("#content_cfg_file").val("");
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
        $(document).on('change', '#content_cfg_file_2', function() {
            var property = document.getElementById("content_cfg_file_2").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file");
                $('#content_cfg_file_2').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#content_cfg_file_2').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: content_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#content_upload_cfg_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#content_upload_cfg_file_2").html(data.content_view_file);
                        $("#content_cfg_attachment_2").val(data.data_file_name);
                        // console.log(data);

                        // additional code

                        $("a.remove_content_cfg_upload").on("click", function(e) {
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
                                    $("#content_upload_cfg_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#content_upload_cfg_file_2").html("");
                                    $("#content_cfg_attachment_2").val("");
                                    $("#content_cfg_file_2").val("");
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
		
        // add remove option at fusion phase in internet form for primary --------------------
        $('#content_add_product').on( 'click', function(e){
            e.preventDefault();
            $(".content_product_price_new").clone(true).insertAfter("#content-my-id").attr('class', 'content_prodcut_price');
        });

        $("#content_remove_product").click(function(e) {
            e.preventDefault();
            $(".content_prodcut_price").last().remove();
        });
        // add remove option at fusion phase in data form for redundant
        $('#content_add_product_2').on( 'click', function(e){
            e.preventDefault();
            $(".content_product_price_new_2").clone(true).insertAfter("#content-my-id-2").attr('class', 'content_prodcut_price_2');
        });

        $("#content_remove_product_2").click(function(e) {
            e.preventDefault();
            $(".content_prodcut_price_2").last().remove();
        });
        // end add remove --------------------------------------------------------------------

        // function for when link type change
        $("#pri_content_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".content_pri_layer_1_fields").slideDown(700);
                $(".content_pri_field").slideUp(700);
            }
            else {
                $(".content_pri_layer_1_fields").slideUp(700);
                $(".content_pri_field").slideDown(700);
            }
        });
        $("#rdn_content_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".content_rdn_layer_1_fields").slideDown(700);
                $(".content_rdn_field").slideUp(700);
                
            }
            else {
                $(".content_rdn_layer_1_fields").slideUp(700);
                $(".content_rdn_field").slideDown(700);
            }
        });

        // function for when link type change
        $("#pri_content_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".content_pri_layer_1_fields").slideDown(700);
                $("#content_pri_ip").attr('disabled', true);
                $("#content_pri_sm").attr('disabled', true);
                $("#content_pri_gw").attr('disabled', true);
                $("#content_pri_valid_id").attr('disabled', true);
                $("#content_pri_bw").attr('disabled', true);
                $("#content_pri_bw_type").attr('disabled', true);
                $("#content_pri_routed_ip").attr('disabled', true);
                $("#content_pri_cp_ip").attr('disabled', true);
                $("#content_pri_host_group").attr('disabled', true);
                $("#content_pri_monitoring_ip").attr('disabled', true);
            }
            else {
                $(".content_pri_layer_1_fields").slideUp(700);
                $("#content_pri_ip").attr('disabled', false);
                $("#content_pri_sm").attr('disabled', false);
                $("#content_pri_gw").attr('disabled', false);
                $("#content_pri_valid_id").attr('disabled', false);
                $("#content_pri_bw").attr('disabled', false);
                $("#content_pri_bw_type").attr('disabled', false);
                $("#content_pri_routed_ip").attr('disabled', false);
                $("#content_pri_cp_ip").attr('disabled', false);
                $("#content_pri_host_group").attr('disabled', false);
                $("#content_pri_monitoring_ip").attr('disabled', false);
            }
        });
        $("#rdn_content_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".content_rdn_layer_1_fields").slideDown(700);
                $("#content_rdn_ip").attr('disabled', true);
                $("#content_rdn_sm").attr('disabled', true);
                $("#content_rdn_gw").attr('disabled', true);
                $("#content_rdn_valid_id").attr('disabled', true);
                $("#content_rdn_bw").attr('disabled', true);
                $("#content_rdn_bw_type").attr('disabled', true);
                $("#content_rdn_routed_ip").attr('disabled', true);
                $("#content_rdn_cp_ip").attr('disabled', true);
                $("#content_rdn_host_group").attr('disabled', true);
                $("#content_rdn_monitoring_ip").attr('disabled', true);
                
            }
            else {
                $(".content_rdn_layer_1_fields").slideUp(700);
                $("#content_rdn_ip").attr('disabled', false);
                $("#content_rdn_sm").attr('disabled', false);
                $("#content_rdn_gw").attr('disabled', false);
                $("#content_rdn_valid_id").attr('disabled', false);
                $("#content_rdn_bw").attr('disabled', false);
                $("#content_rdn_bw_type").attr('disabled', false);
                $("#content_rdn_routed_ip").attr('disabled', false);
                $("#content_rdn_cp_ip").attr('disabled', false);
                $("#content_rdn_host_group").attr('disabled', false);
                $("#content_rdn_monitoring_ip").attr('disabled', false);
            }
        });
		
        /****************** Primary Phase Data Submission ****************/
        $("#content-edit-primary-phase").on('submit', function(e) {
            e.preventDefault();
            /*alert("Form Submitted");
            return false;*/

            // getting all form data
            var form_type = "add_new";
            var service_id = $("#service_id").val();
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
            var customer_id = $("#last_id").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: edit_primary_phase,
                data: {
                    _token: token,
                    form_type: form_type,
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
                    district: district,
                    customer_id: customer_id,
                },
                success: function(data) {
                    $("#service_data_id").val(data.service_data_id);

                    $(".modal-data").append("Primary Data Updated Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_11").removeClass('in').addClass('collapse');
                        $("#collapse_3_12").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#content_btn_primary").prop("disabled", true);
                        $("#content_btn_design").prop("disabled", false);
                    });
                }
            });

        });


        /****************** Design Phase Data Submission ****************/
        $("#content-design-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Design Phase Submitted");

            var service_data_id = $("#service_data_id").val();
            var service_id = $("#service_id").val();
            var content_attachment = $("#content_attachment").val();
            var content_pop_name = $("#content_pop_name").val();
            var content_device_name = $("#content_device_name").val();
            var content_pri_sw_port = $("#content_pri_sw_port").val();
            var content_pri_tx_rx_type = $("input[type='radio'][name='content_pri_tx_rx_type']:checked").val();
            var content_pri_fibar_plan = $("#content_pri_fibar_plan").val();
            var content_pri_existing_fiber = $("input[type='radio'][name='content_pri_existing_fiber']:checked").val();
            var content_pri_existing_fibar_details = $("#content_pri_existing_fibar_details").val();
            var content_pri_implement_as_design = $("input[type='radio'][name='content_pri_implement_as_design']:checked").val();
            var content_pri_design_etr = $("#content_pri_design_etr").val();
            var content_pri_design_assign = $("#content_pri_design_assign").val();
            var content_pri_design_remarks = $("#content_pri_design_remarks").val();

            var content_rdn_attachment = $("#content_rdn_attachment").val();
            var content_rdn_pop_name = $("#content_rdn_pop_name").val();
            var content_rdn_device_name = $("#content_rdn_device_name").val();
            var content_rdn_sw_port = $("#content_rdn_sw_port").val();
            var content_rdn_tx_rx_type = $("input[type='radio'][name='content_rdn_tx_rx_type']:checked").val();
            var content_rdn_fibar_plan = $("#content_rdn_fibar_plan").val();
            var content_rdn_existing_fiber = $("input[type='radio'][name='content_rdn_existing_fiber']:checked").val();
            var content_rdn_existing_fibar_details = $("#content_rdn_existing_fibar_details").val();
            var content_rdn_implement_as_design = $("input[type='radio'][name='content_rdn_implement_as_design']:checked").val();
            var content_rdn_design_etr = $("#content_rdn_design_etr").val();
            var content_rdn_design_assign = $("#content_rdn_design_assign").val();
            var content_rdn_design_remarks = $("#content_rdn_design_remarks").val();

            var content_stage_design = $("input[type='checkbox'][name='content_stage_design']:checked").val();
            content_stage_design = (content_stage_design) ? content_stage_design : "-1";
            var customer_id = $("#last_id").val();

            /*alert("content_attachment: "+content_attachment);
            alert("content_pop_name: "+content_pop_name);
            alert("content_device_name: "+content_device_name);
            alert("content_pri_sw_port: "+content_pri_sw_port);
            alert("content_pri_tx_rx_type: "+content_pri_tx_rx_type);
            alert("content_pri_existing_fiber: "+content_pri_existing_fiber);
            alert("content_pri_existing_fibar_details: "+content_pri_existing_fibar_details);
            alert("content_pri_implement_as_design: "+content_pri_implement_as_design);
            alert("content_pri_design_etr: "+content_pri_design_etr);
            alert("content_pri_design_assign: "+ content_pri_design_assign);
            alert("content_pri_design_remarks: "+content_pri_design_remarks);

            alert("content_rdn_attachment: "+content_rdn_attachment);
            alert("content_rdn_pop_name: "+content_rdn_pop_name);
            alert("content_rdn_device_name: "+content_rdn_device_name);
            alert("content_rdn_sw_port: "+content_rdn_sw_port);
            alert("content_rdn_tx_rx_type: "+content_rdn_tx_rx_type);
            alert("content_rdn_existing_fiber: "+content_rdn_existing_fiber);
            alert("content_rdn_existing_fibar_details: "+content_rdn_existing_fibar_details);
            alert("content_rdn_implement_as_design: "+content_rdn_implement_as_design);
            alert("content_rdn_design_etr: "+content_rdn_design_etr);
            alert("content_rdn_design_assign: "+content_rdn_design_assign);
            alert("content_rdn_design_remarks: "+content_rdn_design_remarks);

            alert(content_stage_design);
            alert(customer_id);

            console.log(content_stage_design);*/

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: content_design_phase,
                data: {
                    _token: token,
                    service_data_id: service_data_id,
                    service_id: service_id,
                    content_pop_name: content_pop_name,
                    content_device_name: content_device_name,
                    content_pri_sw_port: content_pri_sw_port,
                    content_pri_tx_rx_type: content_pri_tx_rx_type,
                    content_pri_fibar_plan: content_pri_fibar_plan,
                    content_pri_existing_fiber: content_pri_existing_fiber,
                    content_pri_existing_fibar_details: content_pri_existing_fibar_details,
                    content_pri_implement_as_design: content_pri_implement_as_design,
                    content_pri_design_etr: content_pri_design_etr,
                    content_pri_design_assign: content_pri_design_assign,
                    content_pri_design_remarks: content_pri_design_remarks,

                    content_rdn_pop_name: content_rdn_pop_name,
                    content_rdn_device_name: content_rdn_device_name,
                    content_rdn_sw_port: content_rdn_sw_port,
                    content_rdn_tx_rx_type: content_rdn_tx_rx_type,
                    content_rdn_fibar_plan: content_rdn_fibar_plan,
                    content_rdn_existing_fiber: content_rdn_existing_fiber,
                    content_rdn_existing_fibar_details: content_rdn_existing_fibar_details,
                    content_rdn_implement_as_design: content_rdn_implement_as_design,
                    content_rdn_design_etr: content_rdn_design_etr,
                    content_rdn_design_assign: content_rdn_design_assign,
                    content_rdn_design_remarks: content_rdn_design_remarks,

                    customer_id: customer_id,
                    content_stage_design: content_stage_design,
                    attachment: content_attachment,
                    rdn_attachment: content_rdn_attachment
                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_12").removeClass('in').addClass('collapse');
                        $("#collapse_3_13").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#content_btn_design").prop("disabled", true);
                        $("#content_btn_link").prop("disabled", false);
                    });
                }
            });


        });


        /****************** Link Information Data Submission ****************/
        $("input[type='checkbox'][name='content_pri_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='content_pri_link_monitoring']:checked").val()) {
                $("#content-schedule-days").slideDown();
            }
            else {
                $("#content-schedule-days").slideUp();
            }
        });
        $("input[type='checkbox'][name='content_rdn_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='content_rdn_link_monitoring']:checked").val()) {
                $("#content-schedule-days-2").slideDown();
            }
            else {
                $("#content-schedule-days-2").slideUp();
            }
        });
        $("#content-link-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            if($("#content_link_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }

            // getting all form data
            var service_data_id = $("#service_data_id").val();
            var service_id = $("#service_id").val();
            var content_cfg_attachment = $("#content_cfg_attachment").val();
            var content_pri_ip = $("#content_pri_ip").val();
            var content_pri_sm = $("#content_pri_sm").val();
            var content_pri_gw = $("#content_pri_gw").val();
            var content_pri_valid_id = $("#content_pri_valid_id").val();
            var content_pri_bw = $("#content_pri_bw").val();
            var content_pri_routed_ip = $("#content_pri_routed_ip").val();
            var content_pri_cp_ip = $("#content_pri_cp_ip").val();
            var content_pri_radio_slave_ip = $("#content_pri_radio_slave_ip").val();
            var content_pri_radio_master_ip = $("#content_pri_radio_master_ip").val();
            var content_pri_host_group = $("#content_pri_host_group").val();
            var content_pri_monitoring_ip = $("#content_pri_monitoring_ip").val();
            var content_pri_link_work_assign = $("#content_pri_link_work_assign").val();
            var content_pri_link_imp_supervisor = $("#content_pri_link_imp_supervisor").val();
            var content_pri_link_work_ert = $("#content_pri_link_work_ert").val();
            var content_pri_link_tec_supervisor = $("#content_pri_link_tec_supervisor").val();
            var content_pri_link_remarks = $("#content_pri_link_remarks").val();
            var content_pri_ac_status = $("#content_pri_ac_status").val();
            var content_pri_signature_tec = $("#content_pri_signature_tec").val();
            var content_pri_signature_imp = $("#content_pri_signature_imp").val();
            var content_pri_link_work_assign_2 = $("#content_pri_link_work_assign_2").val();
            var content_pri_commissioning_date = $("#content_pri_commissioning_date").val();
            var content_pri_signature_design = $("#content_pri_signature_design").val();
            var content_pri_signature_unit_head = $("#content_pri_signature_unit_head").val();
            var content_pri_link_monitoring = $("input[type='checkbox'][name='content_pri_link_monitoring']:checked").val();
            content_pri_link_monitoring = (content_pri_link_monitoring) ? content_pri_link_monitoring : "-1";
            if(content_pri_link_monitoring != '-1') {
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

            var content_cfg_attachment_2 = $("#content_cfg_attachment_2").val();
            var content_rdn_ip = $("#content_rdn_ip").val();
            var content_rdn_sm = $("#content_rdn_sm").val();
            var content_rdn_gw = $("#content_rdn_gw").val();
            var content_rdn_valid_id = $("#content_rdn_valid_id").val();
            var content_rdn_bw = $("#content_rdn_bw").val();
            var content_rdn_routed_ip = $("#content_rdn_routed_ip").val();
            var content_rdn_cp_ip = $("#content_rdn_cp_ip").val();
            var content_rdn_radio_slave_ip = $("#content_rdn_radio_slave_ip").val();
            var content_rdn_radio_master_ip = $("#content_rdn_radio_master_ip").val();
            var content_rdn_host_group = $("#content_rdn_host_group").val();
            var content_rdn_monitoring_ip = $("#content_rdn_monitoring_ip").val();
            var content_rdn_link_work_assign = $("#content_rdn_link_work_assign").val();
            var content_rdn_link_imp_supervisor = $("#content_rdn_link_imp_supervisor").val();
            var content_rdn_link_work_ert = $("#content_rdn_link_work_ert").val();
            var content_rdn_link_tec_supervisor = $("#content_rdn_link_tec_supervisor").val();
            var content_rdn_link_remarks = $("#content_rdn_link_remarks").val();
            var content_rdn_ac_status = $("#content_rdn_ac_status").val();
            var content_rdn_signature_tec = $("#content_rdn_signature_tec").val();
            var content_rdn_signature_imp = $("#content_rdn_signature_imp").val();
            var content_rdn_link_work_assign_2 = $("#content_rdn_link_work_assign_2").val();
            var content_rdn_commissioning_date = $("#content_rdn_commissioning_date").val();
            var content_rdn_signature_design = $("#content_rdn_signature_design").val();
            var content_rdn_signature_unit_head = $("#content_rdn_signature_unit_head").val();
            var content_rdn_link_monitoring = $("input[type='checkbox'][name='content_rdn_link_monitoring']:checked").val();
            content_rdn_link_monitoring = (content_rdn_link_monitoring) ? content_rdn_link_monitoring : "-1";
            if(content_rdn_link_monitoring != '-1') {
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

            var pri_content_link_type = $("#pri_content_link_type").val();
            var rdn_content_link_type = $("#rdn_content_link_type").val();

            // new fields when layer_1 selected
            var content_pri_source_location = $("#content_pri_source_location").val();
            var content_pri_destination_location = $("#content_pri_destination_location").val();
            var content_pri_link_provider = $("#content_pri_link_provider").val();
            var content_rdn_source_location = $("#content_rdn_source_location").val();
            var content_rdn_destination_location = $("#content_rdn_destination_location").val();
            var content_rdn_link_provider = $("#content_rdn_link_provider").val();

            // bw type
            var content_pri_bw_type = $("#content_pri_bw_type").val();
            var content_rdn_bw_type = $("#content_rdn_bw_type").val();

            var customer_id = $("#last_id").val();
            var content_stage_link = $("input[type='checkbox'][name='content_stage_link']:checked").val();
            content_stage_link = (content_stage_link) ? content_stage_link : "-1";

            var connected_point = [];
            $("input[type='text'][name='connected_point[]']").each(function() {
                var connected_point_val = $(this).val();
                connected_point.push(connected_point_val);
            });
            console.log(JSON.stringify(connected_point));

            var source_ip = [];
            $("input[type='text'][name='source_ip[]']").each(function() {
                var source_ip_val = $(this).val();
                source_ip.push(source_ip_val);
            });
            console.log(JSON.stringify(source_ip));

            var destination_ip = [];
            $("input[type='text'][name='destination_ip[]']").each(function() {
                var destination_ip_val = $(this).val();
                destination_ip.push(destination_ip_val);
            });
            console.log(JSON.stringify(destination_ip));

            var bandwith = [];
            $("input[type='text'][name='bandwith[]']").each(function() {
                var bandwith_val = $(this).val();
                bandwith.push(bandwith_val);
            });
            console.log(JSON.stringify(bandwith));

            var poc = [];
            $("input[type='text'][name='poc[]']").each(function() {
                var poc_val = $(this).val();
                poc.push(poc_val);
            });
            console.log(JSON.stringify(poc));

            var remarks = [];
            $("input[type='text'][name='remarks[]']").each(function() {
                var remarks_val = $(this).val();
                remarks.push(remarks_val);
            });
            console.log(JSON.stringify(remarks));

            // ---------------------------------------------------------------------
            var device = [];
            $("input[type='text'][name='device[]']").each(function() {
                var device_val = $(this).val();
                device.push(device_val);
            });
            console.log(JSON.stringify(device));
            var owned_by = [];
            $("input[type='text'][name='owned_by[]']").each(function() {
                var owned_by_val = $(this).val();
                owned_by.push(owned_by_val);
            });
            console.log(JSON.stringify(owned_by));
            var managed_by = [];
            $("input[type='text'][name='managed_by[]']").each(function() {
                var managed_by_val = $(this).val();
                managed_by.push(managed_by_val);
            });
            console.log(JSON.stringify(managed_by));
            var tbl2_remarks = [];
            $("input[type='text'][name='tbl2_remarks[]']").each(function() {
                var tbl2_remarks_val = $(this).val();
                tbl2_remarks.push(tbl2_remarks_val);
            });
            console.log(JSON.stringify(tbl2_remarks));

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: content_link_phase,
                data: {
                    _token: token,

                    pri_content_link_type: pri_content_link_type,
                    rdn_content_link_type: rdn_content_link_type,

                    content_pri_source_location: content_pri_source_location,
                    content_pri_destination_location: content_pri_destination_location,
                    content_pri_link_provider: content_pri_link_provider,
                    content_rdn_source_location: content_rdn_source_location,
                    content_rdn_destination_location: content_rdn_destination_location,
                    content_rdn_link_provider: content_rdn_link_provider,

                    content_pri_bw_type: content_pri_bw_type,
                    content_rdn_bw_type: content_rdn_bw_type,
                    
                    service_data_id: service_data_id,
                    service_id: service_id,
                    customer_id: customer_id,
                    content_cfg_attachment: content_cfg_attachment,
                    content_pri_ip: content_pri_ip,
                    content_pri_sm: content_pri_sm,
                    content_pri_gw: content_pri_gw,
                    content_pri_valid_id: content_pri_valid_id,
                    content_pri_bw: content_pri_bw,
                    content_pri_routed_ip: content_pri_routed_ip,
                    content_pri_cp_ip: content_pri_cp_ip,
                    content_pri_radio_slave_ip: content_pri_radio_slave_ip,
                    content_pri_radio_master_ip: content_pri_radio_master_ip,
                    content_pri_host_group: content_pri_host_group,
                    content_pri_monitoring_ip: content_pri_monitoring_ip,
                    content_pri_link_work_assign: content_pri_link_work_assign,
                    content_pri_link_imp_supervisor: content_pri_link_imp_supervisor,
                    content_pri_link_work_ert: content_pri_link_work_ert,
                    content_pri_link_tec_supervisor: content_pri_link_tec_supervisor,
                    content_pri_link_remarks: content_pri_link_remarks,
                    content_pri_ac_status: content_pri_ac_status,
                    content_pri_signature_tec: content_pri_signature_tec,
                    content_pri_signature_imp: content_pri_signature_imp,
                    content_pri_link_work_assign_2: content_pri_link_work_assign_2,
                    content_pri_commissioning_date: content_pri_commissioning_date,
                    content_pri_signature_design: content_pri_signature_design,
                    content_pri_signature_unit_head: content_pri_signature_unit_head,
                    content_pri_link_monitoring: content_pri_link_monitoring,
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

                    content_cfg_attachment_2: content_cfg_attachment_2,
                    content_rdn_ip: content_rdn_ip,
                    content_rdn_sm: content_rdn_sm,
                    content_rdn_gw: content_rdn_gw,
                    content_rdn_valid_id: content_rdn_valid_id,
                    content_rdn_bw: content_rdn_bw,
                    content_rdn_routed_ip: content_rdn_routed_ip,
                    content_rdn_cp_ip: content_rdn_cp_ip,
                    content_rdn_radio_slave_ip: content_rdn_radio_slave_ip,
                    content_rdn_radio_master_ip: content_rdn_radio_master_ip,
                    content_rdn_host_group: content_rdn_host_group,
                    content_rdn_monitoring_ip: content_rdn_monitoring_ip,
                    content_rdn_link_work_assign: content_rdn_link_work_assign,
                    content_rdn_link_imp_supervisor: content_rdn_link_imp_supervisor,
                    content_rdn_link_work_ert: content_rdn_link_work_ert,
                    content_rdn_link_tec_supervisor: content_rdn_link_tec_supervisor,
                    content_rdn_link_remarks: content_rdn_link_remarks,
                    content_rdn_ac_status: content_rdn_ac_status,
                    content_rdn_signature_tec: content_rdn_signature_tec,
                    content_rdn_signature_imp: content_rdn_signature_imp,
                    content_rdn_link_work_assign_2: content_rdn_link_work_assign_2,
                    content_rdn_commissioning_date: content_rdn_commissioning_date,
                    content_rdn_signature_design: content_rdn_signature_design,
                    content_rdn_signature_unit_head: content_rdn_signature_unit_head,
                    content_rdn_link_monitoring: content_rdn_link_monitoring,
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

                    connected_point: connected_point,
                    source_ip: source_ip,
                    destination_ip: destination_ip,
                    bandwith: bandwith,
                    poc: poc,
                    remarks: remarks,

                    device: device,
                    owned_by: owned_by,
                    managed_by: managed_by,
                    tbl2_remarks: tbl2_remarks

                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        window.location = document.URL;
                    });
                }
            });

        });

        // table one add remove functionalities
        $('#add_table').on( 'click', function(e){
            e.preventDefault();

            $(".table_one").clone(true, true).insertBefore("tr#calc").removeAttr('id').attr('class', 'table_one_clone');
            $("tr.table_one_clone:last").each(function() {
                $("tr.table_one_clone:last input[type=text]").val("");
            });

            // now try -- Allah vorosa

        });

        $("#remove_table").click(function(e) {
            e.preventDefault();
            $(".table_one_clone").last().remove();
        });
        // end------------------------------------------

        // table two add remove functionalities
        $('#add_table_two').on( 'click', function(e) {
            e.preventDefault();

            $(".table_two").clone(true, true).insertBefore("tr#calc_2").removeAttr('id').attr('class', 'table_two_clone');
            $("tr.table_two_clone:last").each(function() {
                $("tr.table_two_clone:last input[type=text]").val("");
            });

            // now try -- Allah vorosa

        });

        $("#remove_table_two").click(function(e) {
            e.preventDefault();
            $(".table_two_clone").last().remove();
        });
        // end------------------------------------------