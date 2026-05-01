        // file upload int primary
        $(document).on('change', '#ipt_file', function() {
            var property = document.getElementById("ipt_file").files[0];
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
                    url: ipt_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#ipt_upload_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#ipt_upload_file").html(data.data_view_file);
                        $("#ipt_attachment").val(data.data_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_ipt_file_upload").on("click", function(e) {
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
                                    $("#ipt_upload_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#ipt_upload_file").html("");
                                    $("#ipt_attachment").val("");
                                    $("#ipt_file").val("");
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
        $(document).on('change', '#ipt_file_2', function() {
            var property = document.getElementById("ipt_file_2").files[0];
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
                    url: ipt_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#ipt_upload_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#ipt_upload_file_2").html(data.data_view_file);
                        $("#ipt_rdn_attachment").val(data.data_file_name);

                        // additional code

                        $("a.remove_ipt_file_upload").on("click", function(e) {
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
                                    $("#ipt_upload_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#ipt_upload_file_2").html("");
                                    $("#ipt_rdn_attachment").val("");
                                    $("#ipt_file_2").val("");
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
        $(document).on('change', '#ipt_cfg_file', function() {

            var property = document.getElementById("ipt_cfg_file").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file for internet");
                $('#ipt_cfg_file').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#ipt_cfg_file').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: ipt_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#ipt_upload_cfg_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#ipt_upload_cfg_file").html(data.ipt_view_file);
                        $("#ipt_cfg_attachment").val(data.ipt_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_ipt_cfg_upload").on("click", function(e) {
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
                                    $("#ipt_upload_cfg_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#ipt_upload_cfg_file").html("");
                                    $("#ipt_cfg_attachment").val("");
                                    $("#ipt_cfg_file").val("");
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
        $(document).on('change', '#ipt_cfg_file_2', function() {
            var property = document.getElementById("ipt_cfg_file_2").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file");
                $('#ipt_cfg_file_2').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#ipt_cfg_file_2').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: ipt_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#ipt_upload_cfg_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#ipt_upload_cfg_file_2").html(data.ipt_view_file);
                        $("#ipt_cfg_attachment_2").val(data.data_file_name);
                        // console.log(data);

                        // additional code

                        $("a.remove_ipt_cfg_upload").on("click", function(e) {
                            e.preventDefault();
                            var file_link = $(this).data('filedata');
                            
                            $.ajax({
                                url: remove_int_file_upload,
                                method: "POST",
                                data: {
                                    _token: token,
                                    file_link: file_link
                                },
                                beforeSend: function() {
                                    $("#ipt_upload_cfg_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#ipt_upload_cfg_file_2").html("");
                                    $("#ipt_cfg_attachment_2").val("");
                                    $("#ipt_cfg_file_2").val("");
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
        
        // hide show functionality for use existing fibar
        $(".ipt_pri_existing_fiber").on('change', function() {
            var details_val = $(this).val();
            // alert(details_val);
            
            if(details_val == "Yes" || details_val == "Other") {
                $("#ipt_existing_fibar_1").slideDown();
            }
            else {
                $("#ipt_existing_fibar_1").slideUp();
            }
        });

        $(".ipt_rdn_existing_fiber").on('change', function() {
            var details_val = $(this).val();
            // alert(details_val);
            
            if(details_val == "Yes" || details_val == "Other") {
                $("#ipt_existing_fibar_2").slideDown();
            }
            else {
                $("#ipt_existing_fibar_2").slideUp();
            }
        });
        // -- end hide show functionality

        // function for when link type change
        $("#pri_ipt_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".ipt_pri_layer_1_fields").slideDown(700);
                $(".ipt_pri_field").slideUp(700);
            }
            else {
                $(".ipt_pri_layer_1_fields").slideUp(700);
                $(".ipt_pri_field").slideDown(700);
            }
        });
        $("#rdn_ipt_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".ipt_rdn_layer_1_fields").slideDown(700);
                $(".ipt_rdn_field").slideUp(700);
            }
            else {
                $(".ipt_rdn_layer_1_fields").slideUp(700);
                $(".ipt_rdn_field").slideDown(700);
            }
        });

        // add remove option at fusion phase in internet form for primary --------------------
        $('#ipt_add_product').on( 'click', function(e){
            e.preventDefault();
            $(".ipt_product_price_new").clone(true).insertAfter("#int-my-id").attr('class', 'ipt_prodcut_price');
        });

        $("#ipt_remove_product").click(function(e) {
            e.preventDefault();
            $(".ipt_prodcut_price").last().remove();
        });
        // add remove option at fusion phase in data form for redundant
        $('#ipt_add_product_2').on( 'click', function(e){
            e.preventDefault();
            $(".ipt_product_price_new_2").clone(true).insertAfter("#int-my-id-2").attr('class', 'ipt_prodcut_price_2');
        });

        $("#ipt_remove_product_2").click(function(e) {
            e.preventDefault();
            $(".ipt_prodcut_price_2").last().remove();
        });
        // end add remove --------------------------------------------------------------------
        
        /****************** Primary Phase Data Submission ****************/
        $("#ipt-primary-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Submitted");

            // check ERT value
            /*if($("#ipt_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var ipt_date = $("#ipt_date").val();
            var ipt_advice_no = $("#ipt_advice_no").val();
            var ipt_client_name = $("#ipt_client_name").val();
            var ipt_area_code = $("#ipt_area_code").val();
            var ipt_service = $("#ipt_service").val();
            
            var ipt_ert = $("#ipt_ert").val();
            var ipt_branch = $("#ipt_branch").val();
            var ipt_address = $("#ipt_address").val();
            var ipt_imp_supervisor = $("#ipt_imp_supervisor").val();
            var ipt_design_supervisor = $("#ipt_design_supervisor").val();
            var ipt_assign = $("#ipt_assign").val();
            var ipt_marketing_person = $("#ipt_marketing_person").val();
            var ipt_contact_1 = $("#ipt_contact_1").val();
            var ipt_contact_2 = $("#ipt_contact_2").val();
            var ipt_contact_3 = $("#ipt_contact_3").val();
            var ipt_contact_4 = $("#ipt_contact_4").val();
            var ipt_contact_5 = $("#ipt_contact_5").val();
            var ipt_contact_6 = $("#ipt_contact_6").val();
            var ipt_phone_1 = $("#ipt_phone_1").val();
            var ipt_phone_2 = $("#ipt_phone_2").val();
            var ipt_phone_3 = $("#ipt_phone_3").val();
            var ipt_phone_4 = $("#ipt_phone_4").val();
            var ipt_phone_5 = $("#ipt_phone_5").val();
            var ipt_phone_6 = $("#ipt_phone_6").val();
            var ipt_email_1 = $("#ipt_email_1").val();
            var ipt_email_2 = $("#ipt_email_2").val();
            var ipt_email_3 = $("#ipt_email_3").val();
            var ipt_email_4 = $("#ipt_email_4").val();
            var ipt_email_5 = $("#ipt_email_5").val();
            var ipt_email_6 = $("#ipt_email_6").val();
            var ipt_stage_primary = $("input[type='checkbox'][name='ipt_stage_primary']:checked").val();
            ipt_stage_primary = (ipt_stage_primary) ? ipt_stage_primary : "-1";
            var ipt_primary_contact = $("input[type='radio'][name='ipt_primary_contact']:checked").val();
            ipt_primary_contact = (ipt_primary_contact) ? ipt_primary_contact : "-1";
            var district = $(".district").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: ipt_primary_phase,
                data: {
                    _token: token,
                    service_id: service_id,
                    ipt_date: ipt_date,
                    ipt_advice_no: ipt_advice_no,
                    ipt_client_name: ipt_client_name,
                    ipt_area_code: ipt_area_code,
                    ipt_service: ipt_service,
                    
                    ipt_ert: ipt_ert,
                    ipt_branch: ipt_branch,
                    ipt_address: ipt_address,
                    ipt_imp_supervisor: ipt_imp_supervisor,
                    ipt_design_supervisor: ipt_design_supervisor,
                    ipt_assign: ipt_assign,
                    ipt_contact_1: ipt_contact_1,
                    ipt_contact_2: ipt_contact_2,
                    ipt_contact_3: ipt_contact_3,
                    ipt_contact_4: ipt_contact_4,
                    ipt_contact_5: ipt_contact_5,
                    ipt_contact_6: ipt_contact_6,
                    ipt_phone_1: ipt_phone_1,
                    ipt_phone_2: ipt_phone_2,
                    ipt_phone_3: ipt_phone_3,
                    ipt_phone_4: ipt_phone_4,
                    ipt_phone_5: ipt_phone_5,
                    ipt_phone_6: ipt_phone_6,
                    ipt_email_1: ipt_email_1,
                    ipt_email_2: ipt_email_2,
                    ipt_email_3: ipt_email_3,
                    ipt_email_4: ipt_email_4,
                    ipt_email_5: ipt_email_5,
                    ipt_email_6: ipt_email_6,
                    ipt_stage_primary: ipt_stage_primary,
                    ipt_marketing_person: ipt_marketing_person,
                    ipt_primary_contact: ipt_primary_contact,
                    district: district
                },
                success: function(data) {
                    console.log(data.last_insert_id);
                    $("#ipt_last_id").val(data.last_insert_id);
                    $("#ipt_service_data_id").val(data.service_data_id);

                    $(".modal-data").append("IPT Data Inserted Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_11").removeClass('in').addClass('collapse');
                        $("#collapse_3_12").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#ipt_btn_primary").prop("disabled", true);
                        $("#ipt_btn_design").prop("disabled", false);
                    });
                }
            });

        });


        /****************** Design Phase Data Submission ****************/
        $("#ipt-design-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Design Phase Submitted");

            var ipt_service_data_id = $("#ipt_service_data_id").val();
            var ipt_service_id = $("#service_type option:selected").attr("data-service");
            var ipt_attachment = $("#ipt_attachment").val();
            var ipt_pop_name = $("#ipt_pop_name").val();
            var ipt_device_name = $("#ipt_device_name").val();
            var ipt_pri_sw_port = $("#ipt_pri_sw_port").val();
            var ipt_pri_tx_rx_type = $("input[type='radio'][name='ipt_pri_tx_rx_type']:checked").val();
            var ipt_pri_fibar_plan = $("#ipt_pri_fibar_plan").val();
            var ipt_pri_existing_fiber = $("input[type='radio'][name='ipt_pri_existing_fiber']:checked").val();
            var ipt_pri_existing_fibar_details = $("#ipt_pri_existing_fibar_details").val();
            var ipt_pri_implement_as_design = $("input[type='radio'][name='ipt_pri_implement_as_design']:checked").val();
            var ipt_pri_design_etr = $("#ipt_pri_design_etr").val();
            var ipt_pri_design_assign = $("#ipt_pri_design_assign").val();
            var ipt_pri_design_remarks = $("#ipt_pri_design_remarks").val();

            var ipt_rdn_attachment = $("#ipt_rdn_attachment").val();
            var ipt_rdn_pop_name = $("#ipt_rdn_pop_name").val();
            var ipt_rdn_device_name = $("#ipt_rdn_device_name").val();
            var ipt_rdn_sw_port = $("#ipt_rdn_sw_port").val();
            var ipt_rdn_tx_rx_type = $("input[type='radio'][name='ipt_rdn_tx_rx_type']:checked").val();
            var ipt_rdn_fibar_plan = $("#ipt_rdn_fibar_plan").val();
            var ipt_rdn_existing_fiber = $("input[type='radio'][name='ipt_rdn_existing_fiber']:checked").val();
            var ipt_rdn_existing_fibar_details = $("#ipt_rdn_existing_fibar_details").val();
            var ipt_rdn_implement_as_design = $("input[type='radio'][name='ipt_rdn_implement_as_design']:checked").val();
            var ipt_rdn_design_etr = $("#ipt_rdn_design_etr").val();
            var ipt_rdn_design_assign = $("#ipt_rdn_design_assign").val();
            var ipt_rdn_design_remarks = $("#ipt_rdn_design_remarks").val();

            // sw ip
            var ipt_pri_sw_ip = $("#ipt_pop_name").find(':selected').attr('ipt-pri-ip');
            var ipt_rdn_sw_ip = $("#ipt_rdn_pop_name").find(':selected').attr('ipt-rdn-ip');

            var ipt_stage_design = $("input[type='checkbox'][name='ipt_stage_design']:checked").val();
            ipt_stage_design = (ipt_stage_design) ? ipt_stage_design : "-1";
            var customer_id = $("#ipt_last_id").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: ipt_design_phase,
                data: {
                    _token: token,
                    ipt_pri_sw_ip: ipt_pri_sw_ip,
                    ipt_rdn_sw_ip: ipt_rdn_sw_ip,
                    
                    service_data_id: ipt_service_data_id,
                    service_id: ipt_service_id,
                    ipt_pop_name: ipt_pop_name,
                    ipt_device_name: ipt_device_name,
                    ipt_pri_sw_port: ipt_pri_sw_port,
                    ipt_pri_tx_rx_type: ipt_pri_tx_rx_type,
                    ipt_pri_fibar_plan: ipt_pri_fibar_plan,
                    ipt_pri_existing_fiber: ipt_pri_existing_fiber,
                    ipt_pri_existing_fibar_details: ipt_pri_existing_fibar_details,
                    ipt_pri_implement_as_design: ipt_pri_implement_as_design,
                    ipt_pri_design_etr: ipt_pri_design_etr,
                    ipt_pri_design_assign: ipt_pri_design_assign,
                    ipt_pri_design_remarks: ipt_pri_design_remarks,

                    ipt_rdn_pop_name: ipt_rdn_pop_name,
                    ipt_rdn_device_name: ipt_rdn_device_name,
                    ipt_rdn_sw_port: ipt_rdn_sw_port,
                    ipt_rdn_tx_rx_type: ipt_rdn_tx_rx_type,
                    ipt_rdn_fibar_plan: ipt_rdn_fibar_plan,
                    ipt_rdn_existing_fiber: ipt_rdn_existing_fiber,
                    ipt_rdn_existing_fibar_details: ipt_rdn_existing_fibar_details,
                    ipt_rdn_implement_as_design: ipt_rdn_implement_as_design,
                    ipt_rdn_design_etr: ipt_rdn_design_etr,
                    ipt_rdn_design_assign: ipt_rdn_design_assign,
                    ipt_rdn_design_remarks: ipt_rdn_design_remarks,

                    customer_id: customer_id,
                    ipt_stage_design: ipt_stage_design,
                    attachment: ipt_attachment,
                    rdn_attachment: ipt_rdn_attachment
                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_12").removeClass('in').addClass('collapse');
                        $("#collapse_3_13").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#data_btn_design").prop("disabled", true);
                        $("#ipt_btn_cable").prop("disabled", false);
                    });
                }
            });


        });


        /****************** Cable Work Data Submission ****************/
        $("#ipt-cable-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Cable Phase Submitted");

            // check ERT value
            /*if($("#ipt_cable_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var ipt_service_data_id = $("#ipt_service_data_id").val();
            var ipt_service_id = $("#service_type option:selected").attr("data-service");
            var ipt_pri_fiber_core = $("#ipt_pri_fiber_core").val();
            var ipt_pri_core_length = $("#ipt_pri_core_length").val();
            var ipt_pri_cable_reading = $("#ipt_pri_cable_reading").val();
            var ipt_pri_cable_work_ert = $("#ipt_pri_cable_work_ert").val();
            var ipt_pri_cable_work_done_by = $("#ipt_pri_cable_work_done_by").val();
            var ipt_pri_supervised_by = $("#ipt_pri_supervised_by").val();
            var ipt_pri_cable_work_assign = $("#ipt_pri_cable_work_assign").val();

            var ipt_rdn_fiber_core = $("#ipt_rdn_fiber_core").val();
            var ipt_rdn_core_length = $("#ipt_rdn_core_length").val();
            var ipt_rdn_cable_reading = $("#ipt_rdn_cable_reading").val();
            var ipt_rdn_cable_work_ert = $("#ipt_rdn_cable_work_ert").val();
            var ipt_rdn_cable_work_done_by = $("#ipt_rdn_cable_work_done_by").val();
            var ipt_rdn_supervised_by = $("#ipt_rdn_supervised_by").val();
            var ipt_rdn_cable_work_assign = $("#ipt_rdn_cable_work_assign").val();

            var customer_id = $("#ipt_last_id").val();
            var ipt_stage_cable = $("input[type='checkbox'][name='ipt_stage_cable']:checked").val();
            ipt_stage_cable = (ipt_stage_cable) ? ipt_stage_cable : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: ipt_cable_phase,
                data: {
                    _token: token,
                    service_data_id: ipt_service_data_id,
                    service_id: ipt_service_id,
                    ipt_pri_fiber_core: ipt_pri_fiber_core,
                    ipt_pri_core_length: ipt_pri_core_length,
                    ipt_pri_cable_reading: ipt_pri_cable_reading,
                    ipt_pri_cable_work_ert: ipt_pri_cable_work_ert,
                    ipt_pri_cable_work_done_by: ipt_pri_cable_work_done_by,
                    ipt_pri_supervised_by: ipt_pri_supervised_by,
                    ipt_pri_cable_work_assign: ipt_pri_cable_work_assign,

                    ipt_rdn_fiber_core: ipt_rdn_fiber_core,
                    ipt_rdn_core_length: ipt_rdn_core_length,
                    ipt_rdn_cable_reading: ipt_rdn_cable_reading,
                    ipt_rdn_cable_work_ert: ipt_rdn_cable_work_ert,
                    ipt_rdn_cable_work_done_by: ipt_rdn_cable_work_done_by,
                    ipt_rdn_supervised_by: ipt_rdn_supervised_by,
                    ipt_rdn_cable_work_assign: ipt_rdn_cable_work_assign,

                    ipt_stage_cable: ipt_stage_cable,
                    customer_id: customer_id

                },
                success: function(data) {
                    // console.log(data.last_insert_id);
                    // $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_13").removeClass('in').addClass('collapse');
                        $("#collapse_3_14").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#ipt_btn_cable").prop("disabled", true);
                        $("#ipt_btn_fusion").removeAttr("disabled", false);
                    });
                }
            });

        });


        /****************** Fusion Work Data Submission ****************/
        $("input[type='radio'][name='ipt_pri_dist_boom_cable']").on("change", function() {
            if($("input[type='radio'][name='ipt_pri_dist_boom_cable']:checked").val() == 'Yes') {
                $("#ipt_pri_dist_boom_cable_details").slideDown();
            }
            else {
                $("#ipt_pri_dist_boom_cable_details").slideUp();
            }
        });
        $("input[type='radio'][name='ipt_rdn_dist_boom_cable']").on("change", function() {
            if($("input[type='radio'][name='ipt_rdn_dist_boom_cable']:checked").val() == 'Yes') {
                $("#ipt_rdn_dist_boom_cable_details").slideDown();
            }
            else {
                $("#ipt_rdn_dist_boom_cable_details").slideUp();
            }
        });

        $("#ipt-fusion-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            /*if($("#ipt_fusion_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var ipt_service_data_id = $("#ipt_service_data_id").val();
            var service_id = $("#service_type option:selected").attr("data-service");
            var ipt_pri_fpc_tag = $("input[type='radio'][name='ipt_pri_fpc_tag']:checked").val();
            var ipt_pri_utp_tag = $("input[type='radio'][name='ipt_pri_utp_tag']:checked").val();
            var ipt_pri_ifc_nos = $("#ipt_pri_ifc_nos").val();
            var ipt_pri_dist_boom_cable = $("input[type='radio'][name='ipt_pri_dist_boom_cable']:checked").val();
            var ipt_pri_dbx_fusion_by = $("#ipt_pri_dbx_fusion_by").val();
            var ipt_pri_cp_fusion_by = $("#ipt_pri_cp_fusion_by").val();
            var ipt_pri_other_fusion_by = $("#ipt_pri_other_fusion_by").val();
            var ipt_pri_fusion_work_ert = $("#ipt_pri_fusion_work_ert").val();
            var ipt_pri_fusion_imp_supervisior = $("#ipt_pri_fusion_imp_supervisior").val();
            var ipt_pri_fusion_tec_supervisor = $("#ipt_pri_fusion_tec_supervisor").val();
            var ipt_pri_fusion_work_assign = $("#ipt_pri_fusion_work_assign").val();
            var ipt_pri_dist_boom_cable_details = $("#ipt_pri_dist_boom_cable_details").val();
            var device_name = $(".ipt_device_name_1").map(function() {
                return $(this).val();
            });
            var ipt_device_name_1 = (device_name[0]) ? device_name[0] : "";
            var ipt_device_name_2 = (device_name[1]) ? device_name[1] : "";
            var ipt_device_name_3 = (device_name[2]) ? device_name[2] : "";
            var ipt_device_name_4 = (device_name[3]) ? device_name[3] : "";
            var model_name = $(".ipt_device_model_1").map(function() {
                return $(this).val();
            });
            var ipt_device_model_1 = (model_name[0]) ? model_name[0] : "";
            var ipt_device_model_2 = (model_name[1]) ? model_name[1] : "";
            var ipt_device_model_3 = (model_name[2]) ? model_name[2] : "";
            var ipt_device_model_4 = (model_name[3]) ? model_name[3] : "";

            var ipt_rdn_fpc_tag = $("input[type='radio'][name='ipt_rdn_fpc_tag']:checked").val();
            var ipt_rdn_utp_tag = $("input[type='radio'][name='ipt_rdn_utp_tag']:checked").val();
            var ipt_rdn_ifc_nos = $("#ipt_rdn_ifc_nos").val();
            var ipt_rdn_dist_boom_cable = $("input[type='radio'][name='ipt_rdn_dist_boom_cable']:checked").val();
            var ipt_rdn_dbx_fusion_by = $("#ipt_rdn_dbx_fusion_by").val();
            var ipt_rdn_cp_fusion_by = $("#ipt_rdn_cp_fusion_by").val();
            var ipt_rdn_other_fusion_by = $("#ipt_rdn_other_fusion_by").val();
            var ipt_rdn_fusion_work_ert = $("#ipt_rdn_fusion_work_ert").val();
            var ipt_rdn_fusion_imp_supervisior = $("#ipt_rdn_fusion_imp_supervisior").val();
            var ipt_rdn_fusion_tec_supervisor = $("#ipt_rdn_fusion_tec_supervisor").val();
            var ipt_rdn_fusion_work_assign = $("#ipt_rdn_fusion_work_assign").val();
            var ipt_rdn_dist_boom_cable_details = $("#ipt_rdn_dist_boom_cable_details").val();
            var device_name_2 = $(".ipt_device_name_2").map(function() {
                return $(this).val();
            });
            var ipt_device_name_5 = (device_name_2[0]) ? device_name_2[0] : "";
            var ipt_device_name_6 = (device_name_2[1]) ? device_name_2[1] : "";
            var ipt_device_name_7 = (device_name_2[2]) ? device_name_2[2] : "";
            var ipt_device_name_8 = (device_name_2[3]) ? device_name_2[3] : "";
            var model_name_2 = $(".ipt_device_model_2").map(function() {
                return $(this).val();
            });
            var ipt_device_model_5 = (model_name_2[0]) ? model_name_2[0] : "";
            var ipt_device_model_6 = (model_name_2[1]) ? model_name_2[1] : "";
            var ipt_device_model_7 = (model_name_2[2]) ? model_name_2[2] : "";
            var ipt_device_model_8 = (model_name_2[3]) ? model_name_2[3] : "";

            var customer_id = $("#ipt_last_id").val();
            var ipt_stage_fusion = $("input[type='checkbox'][name='ipt_stage_fusion']:checked").val();
            ipt_stage_fusion = (ipt_stage_fusion) ? ipt_stage_fusion : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: ipt_fusion_phase,
                data: {
                    _token: token,
                    service_data_id: ipt_service_data_id,
                    service_id: service_id,
                    ipt_pri_fpc_tag: ipt_pri_fpc_tag,
                    ipt_pri_utp_tag: ipt_pri_utp_tag,
                    ipt_pri_ifc_nos: ipt_pri_ifc_nos,
                    ipt_pri_dist_boom_cable: ipt_pri_dist_boom_cable,
                    ipt_pri_dbx_fusion_by: ipt_pri_dbx_fusion_by,
                    ipt_pri_cp_fusion_by: ipt_pri_cp_fusion_by,
                    ipt_pri_other_fusion_by: ipt_pri_other_fusion_by,
                    ipt_pri_fusion_work_ert: ipt_pri_fusion_work_ert,
                    ipt_pri_fusion_imp_supervisior: ipt_pri_fusion_imp_supervisior,
                    ipt_pri_fusion_tec_supervisor: ipt_pri_fusion_tec_supervisor,
                    ipt_pri_fusion_work_assign: ipt_pri_fusion_work_assign,
                    ipt_pri_dist_boom_cable_details: ipt_pri_dist_boom_cable_details,
                    ipt_device_name_1: ipt_device_name_1,
                    ipt_device_name_2: ipt_device_name_2,
                    ipt_device_name_3: ipt_device_name_3,
                    ipt_device_name_4: ipt_device_name_4,
                    ipt_device_model_1: ipt_device_model_1,
                    ipt_device_model_2: ipt_device_model_2,
                    ipt_device_model_3: ipt_device_model_3,
                    ipt_device_model_4: ipt_device_model_4,

                    ipt_rdn_fpc_tag: ipt_rdn_fpc_tag,
                    ipt_rdn_utp_tag: ipt_rdn_utp_tag,
                    ipt_rdn_ifc_nos: ipt_rdn_ifc_nos,
                    ipt_rdn_dist_boom_cable: ipt_rdn_dist_boom_cable,
                    ipt_rdn_dbx_fusion_by: ipt_rdn_dbx_fusion_by,
                    ipt_rdn_cp_fusion_by: ipt_rdn_cp_fusion_by,
                    ipt_rdn_other_fusion_by: ipt_rdn_other_fusion_by,
                    ipt_rdn_fusion_work_ert: ipt_rdn_fusion_work_ert,
                    ipt_rdn_fusion_imp_supervisior: ipt_rdn_fusion_imp_supervisior,
                    ipt_rdn_fusion_tec_supervisor: ipt_rdn_fusion_tec_supervisor,
                    ipt_rdn_fusion_work_assign: ipt_rdn_fusion_work_assign,
                    ipt_rdn_dist_boom_cable_details: ipt_rdn_dist_boom_cable_details,
                    ipt_device_name_5: ipt_device_name_5,
                    ipt_device_name_6: ipt_device_name_6,
                    ipt_device_name_7: ipt_device_name_7,
                    ipt_device_name_8: ipt_device_name_8,
                    ipt_device_model_5: ipt_device_model_5,
                    ipt_device_model_6: ipt_device_model_6,
                    ipt_device_model_7: ipt_device_model_7,
                    ipt_device_model_8: ipt_device_model_8,

                    ipt_stage_fusion: ipt_stage_fusion,
                    customer_id: customer_id

                },
                success: function(data) {
                    // console.log(data.last_insert_id);
                    // $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_14").removeClass('in').addClass('collapse');
                        $("#collapse_3_15").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#ipt_btn_fusion").prop("disabled", true);
                        $("#ipt_btn_link").removeAttr("disabled", false);
                    });
                }
            });

        });


        /****************** Link Information Data Submission ****************/
        $("input[type='checkbox'][name='ipt_pri_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='ipt_pri_link_monitoring']:checked").val()) {
                $("#int-schedule-days").slideDown();
            }
            else {
                $("#int-schedule-days").slideUp();
            }
        });
        $("input[type='checkbox'][name='ipt_rdn_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='ipt_rdn_link_monitoring']:checked").val()) {
                $("#int-schedule-days-2").slideDown();
            }
            else {
                $("#int-schedule-days-2").slideUp();
            }
        });
        $("#ipt-link-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            if($("#ipt_link_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }

            // getting all form data
            var ipt_service_data_id = $("#ipt_service_data_id").val();
            var service_id = $("#service_type option:selected").attr("data-service");
            var ipt_cfg_attachment = $("#ipt_cfg_attachment").val();
            var ipt_pri_ip = $("#ipt_pri_ip").val();
            var ipt_pri_sm = $("#ipt_pri_sm").val();
            var ipt_pri_gw = $("#ipt_pri_gw").val();
            var ipt_pri_valid_id = $("#ipt_pri_valid_id").val();
            var ipt_pri_bw = $("#ipt_pri_bw").val();
            var ipt_pri_routed_ip = $("#ipt_pri_routed_ip").val();
            var ipt_pri_cp_ip = $("#ipt_pri_cp_ip").val();

            var ipt_pri_hosted_server_ip = $("#ipt_pri_hosted_server_ip").val();
            var ipt_pri_number_of_channel = $("#ipt_pri_number_of_channel").val();
            var ipt_pri_number = $("#ipt_pri_number").val();

            var ipt_pri_radio_slave_ip = $("#ipt_pri_radio_slave_ip").val();
            var ipt_pri_radio_master_ip = $("#ipt_pri_radio_master_ip").val();
            var ipt_pri_host_group = $("#ipt_pri_host_group").val();
            var ipt_pri_monitoring_ip = $("#ipt_pri_monitoring_ip").val();
            var ipt_pri_link_work_assign = $("#ipt_pri_link_work_assign").val();
            var ipt_pri_link_imp_supervisor = $("#ipt_pri_link_imp_supervisor").val();
            var ipt_pri_link_work_ert = $("#ipt_pri_link_work_ert").val();
            var ipt_pri_link_tec_supervisor = $("#ipt_pri_link_tec_supervisor").val();
            var ipt_pri_link_remarks = $("#ipt_pri_link_remarks").val();
            var ipt_pri_ac_status = $("#ipt_pri_ac_status").val();
            var ipt_pri_signature_tec = $("#ipt_pri_signature_tec").val();
            var ipt_pri_signature_imp = $("#ipt_pri_signature_imp").val();
            var ipt_pri_link_work_assign_2 = $("#ipt_pri_link_work_assign_2").val();
            var ipt_pri_commissioning_date = $("#ipt_pri_commissioning_date").val();
            var ipt_pri_signature_design = $("#ipt_pri_signature_design").val();
            var ipt_pri_signature_unit_head = $("#ipt_pri_signature_unit_head").val();
            var ipt_pri_link_monitoring = $("input[type='checkbox'][name='ipt_pri_link_monitoring']:checked").val();
            ipt_pri_link_monitoring = (ipt_pri_link_monitoring) ? ipt_pri_link_monitoring : "-1";
            if(ipt_pri_link_monitoring != '-1') {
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

            var ipt_cfg_attachment_2 = $("#ipt_cfg_attachment_2").val();
            var ipt_rdn_ip = $("#ipt_rdn_ip").val();
            var ipt_rdn_sm = $("#ipt_rdn_sm").val();
            var ipt_rdn_gw = $("#ipt_rdn_gw").val();
            var ipt_rdn_valid_id = $("#ipt_rdn_valid_id").val();
            var ipt_rdn_bw = $("#ipt_rdn_bw").val();
            var ipt_rdn_routed_ip = $("#ipt_rdn_routed_ip").val();
            var ipt_rdn_cp_ip = $("#ipt_rdn_cp_ip").val();

            var ipt_rdn_hosted_server_ip = $("#ipt_rdn_hosted_server_ip").val();
            var ipt_rdn_number_of_channel = $("#ipt_rdn_number_of_channel").val();
            var ipt_rdn_number = $("#ipt_rdn_number").val();

            var ipt_rdn_radio_slave_ip = $("#ipt_rdn_radio_slave_ip").val();
            var ipt_rdn_radio_master_ip = $("#ipt_rdn_radio_master_ip").val();
            var ipt_rdn_host_group = $("#ipt_rdn_host_group").val();
            var ipt_rdn_monitoring_ip = $("#ipt_rdn_monitoring_ip").val();
            var ipt_rdn_link_work_assign = $("#ipt_rdn_link_work_assign").val();
            var ipt_rdn_link_imp_supervisor = $("#ipt_rdn_link_imp_supervisor").val();
            var ipt_rdn_link_work_ert = $("#ipt_rdn_link_work_ert").val();
            var ipt_rdn_link_tec_supervisor = $("#ipt_rdn_link_tec_supervisor").val();
            var ipt_rdn_link_remarks = $("#ipt_rdn_link_remarks").val();
            var ipt_rdn_ac_status = $("#ipt_rdn_ac_status").val();
            var ipt_rdn_signature_tec = $("#ipt_rdn_signature_tec").val();
            var ipt_rdn_signature_imp = $("#ipt_rdn_signature_imp").val();
            var ipt_rdn_link_work_assign_2 = $("#ipt_rdn_link_work_assign_2").val();
            var ipt_rdn_commissioning_date = $("#ipt_rdn_commissioning_date").val();
            var ipt_rdn_signature_design = $("#ipt_rdn_signature_design").val();
            var ipt_rdn_signature_unit_head = $("#ipt_rdn_signature_unit_head").val();
            var ipt_rdn_link_monitoring = $("input[type='checkbox'][name='ipt_rdn_link_monitoring']:checked").val();
            ipt_rdn_link_monitoring = (ipt_rdn_link_monitoring) ? ipt_rdn_link_monitoring : "-1";
            if(ipt_rdn_link_monitoring != '-1') {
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
            var pri_ipt_link_type = $("#pri_ipt_link_type").val();
            var rdn_ipt_link_type = $("#rdn_ipt_link_type").val();

            // new fields when layer_1 selected
            variptpri_source_location = $("#ipt_pri_source_location").val();
            var ipt_pri_destination_location = $("#ipt_pri_destination_location").val();
            var ipt_pri_link_provider = $("#ipt_pri_link_provider").val();
            var ipt_rdn_source_location = $("#ipt_rdn_source_location").val();
            var ipt_rdn_destination_location = $("#ipt_rdn_destination_location").val();
            var ipt_rdn_link_provider = $("#ipt_rdn_link_provider").val();

            // bw type
            var ipt_pri_bw_type = $("#ipt_pri_bw_type").val();
            var ipt_rdn_bw_type = $("#ipt_rdn_bw_type").val();

            var customer_id = $("#ipt_last_id").val();
            var ipt_stage_link = $("input[type='checkbox'][name='ipt_stage_link']:checked").val();
            ipt_stage_link = (ipt_stage_link) ? ipt_stage_link : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: ipt_link_phase,
                data: {
                    _token: token,
                    pri_ipt_link_type: pri_ipt_link_type,
                    rdn_ipt_link_type: rdn_ipt_link_type,

                    ipt_pri_source_location: ipt_pri_source_location,
                    ipt_pri_destination_location: ipt_pri_destination_location,
                    ipt_pri_link_provider: ipt_pri_link_provider,
                    ipt_rdn_source_location: ipt_rdn_source_location,
                    ipt_rdn_destination_location: ipt_rdn_destination_location,
                    ipt_rdn_link_provider: ipt_rdn_link_provider,

                    ipt_pri_bw_type: ipt_pri_bw_type,
                    ipt_rdn_bw_type: ipt_rdn_bw_type,
                    
                    service_data_id: ipt_service_data_id,
                    service_id: service_id,
                    customer_id: customer_id,
                    ipt_cfg_attachment: ipt_cfg_attachment,
                    ipt_pri_ip: ipt_pri_ip,
                    ipt_pri_sm: ipt_pri_sm,
                    ipt_pri_gw: ipt_pri_gw,
                    ipt_pri_valid_id: ipt_pri_valid_id,
                    ipt_pri_bw: ipt_pri_bw,
                    ipt_pri_routed_ip: ipt_pri_routed_ip,
                    ipt_pri_cp_ip: ipt_pri_cp_ip,

                    ipt_pri_hosted_server_ip: ipt_pri_hosted_server_ip,
                    ipt_pri_number_of_channel: ipt_pri_number_of_channel,
                    ipt_pri_number: ipt_pri_number,

                    ipt_pri_radio_slave_ip: ipt_pri_radio_slave_ip,
                    ipt_pri_radio_master_ip: ipt_pri_radio_master_ip,
                    ipt_pri_host_group: ipt_pri_host_group,
                    ipt_pri_monitoring_ip: ipt_pri_monitoring_ip,
                    ipt_pri_link_work_assign: ipt_pri_link_work_assign,
                    ipt_pri_link_imp_supervisor: ipt_pri_link_imp_supervisor,
                    ipt_pri_link_work_ert: ipt_pri_link_work_ert,
                    ipt_pri_link_tec_supervisor: ipt_pri_link_tec_supervisor,
                    ipt_pri_link_remarks: ipt_pri_link_remarks,
                    ipt_pri_ac_status: ipt_pri_ac_status,
                    ipt_pri_signature_tec: ipt_pri_signature_tec,
                    ipt_pri_signature_imp: ipt_pri_signature_imp,
                    ipt_pri_link_work_assign_2: ipt_pri_link_work_assign_2,
                    ipt_pri_commissioning_date: ipt_pri_commissioning_date,
                    ipt_pri_signature_design: ipt_pri_signature_design,
                    ipt_pri_signature_unit_head: ipt_pri_signature_unit_head,
                    ipt_pri_link_monitoring: ipt_pri_link_monitoring,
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

                    ipt_cfg_attachment_2: ipt_cfg_attachment_2,
                    ipt_rdn_ip: ipt_rdn_ip,
                    ipt_rdn_sm: ipt_rdn_sm,
                    ipt_rdn_gw: ipt_rdn_gw,
                    ipt_rdn_valid_id: ipt_rdn_valid_id,
                    ipt_rdn_bw: ipt_rdn_bw,
                    ipt_rdn_routed_ip: ipt_rdn_routed_ip,
                    ipt_rdn_cp_ip: ipt_rdn_cp_ip,

                    ipt_rdn_hosted_server_ip: ipt_rdn_hosted_server_ip,
                    ipt_rdn_number_of_channel: ipt_rdn_number_of_channel,
                    ipt_rdn_number: ipt_rdn_number,

                    ipt_rdn_radio_slave_ip: ipt_rdn_radio_slave_ip,
                    ipt_rdn_radio_master_ip: ipt_rdn_radio_master_ip,
                    ipt_rdn_host_group: ipt_rdn_host_group,
                    ipt_rdn_monitoring_ip: ipt_rdn_monitoring_ip,
                    ipt_rdn_link_work_assign: ipt_rdn_link_work_assign,
                    ipt_rdn_link_imp_supervisor: ipt_rdn_link_imp_supervisor,
                    ipt_rdn_link_work_ert: ipt_rdn_link_work_ert,
                    ipt_rdn_link_tec_supervisor: ipt_rdn_link_tec_supervisor,
                    ipt_rdn_link_remarks: ipt_rdn_link_remarks,
                    ipt_rdn_ac_status: ipt_rdn_ac_status,
                    ipt_rdn_signature_tec: ipt_rdn_signature_tec,
                    ipt_rdn_signature_imp: ipt_rdn_signature_imp,
                    ipt_rdn_link_work_assign_2: ipt_rdn_link_work_assign_2,
                    ipt_rdn_commissioning_date: ipt_rdn_commissioning_date,
                    ipt_rdn_signature_design: ipt_rdn_signature_design,
                    ipt_rdn_signature_unit_head: ipt_rdn_signature_unit_head,
                    ipt_rdn_link_monitoring: ipt_rdn_link_monitoring,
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
                    // console.log(data.last_insert_id);
                    // $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        window.location = './create-customer';
                    });
                }
            });

        });