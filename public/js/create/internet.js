        // file upload int primary
        $(document).on('change', '#int_file', function() {
            var property = document.getElementById("int_file").files[0];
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
                    url: int_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#int_upload_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#int_upload_file").html(data.data_view_file);
                        $("#int_attachment").val(data.data_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_int_file_upload").on("click", function(e) {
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
                                    $("#int_upload_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#int_upload_file").html("");
                                    $("#int_attachment").val("");
                                    $("#int_file").val("");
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
        $(document).on('change', '#int_file_2', function() {
            var property = document.getElementById("int_file_2").files[0];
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
                    url: int_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#int_upload_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#int_upload_file_2").html(data.data_view_file);
                        $("#int_rdn_attachment").val(data.data_file_name);

                        // additional code

                        $("a.remove_int_file_upload").on("click", function(e) {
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
                                    $("#int_upload_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#int_upload_file_2").html("");
                                    $("#int_rdn_attachment").val("");
                                    $("#int_file_2").val("");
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
        $(document).on('change', '#int_cfg_file', function() {

            var property = document.getElementById("int_cfg_file").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file for internet");
                $('#int_cfg_file').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#int_cfg_file').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: int_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#int_upload_cfg_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#int_upload_cfg_file").html(data.int_view_file);
                        $("#int_cfg_attachment").val(data.int_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_int_cfg_upload").on("click", function(e) {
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
                                    $("#int_upload_cfg_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#int_upload_cfg_file").html("");
                                    $("#int_cfg_attachment").val("");
                                    $("#int_cfg_file").val("");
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
        $(document).on('change', '#int_cfg_file_2', function() {
            var property = document.getElementById("int_cfg_file_2").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file");
                $('#int_cfg_file_2').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#int_cfg_file_2').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: int_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#int_upload_cfg_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#int_upload_cfg_file_2").html(data.int_view_file);
                        $("#int_cfg_attachment_2").val(data.data_file_name);
                        // console.log(data);

                        // additional code

                        $("a.remove_int_cfg_upload").on("click", function(e) {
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
                                    $("#int_upload_cfg_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#int_upload_cfg_file_2").html("");
                                    $("#int_cfg_attachment_2").val("");
                                    $("#int_cfg_file_2").val("");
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
        $(".int_pri_existing_fiber").on('change', function() {
            var details_val = $(this).val();
            // alert(details_val);
            
            if(details_val == "Yes" || details_val == "Other") {
                $("#int_existing_fibar_1").slideDown();
            }
            else {
                $("#int_existing_fibar_1").slideUp();
            }
        });

        $(".int_rdn_existing_fiber").on('change', function() {
            var details_val = $(this).val();
            // alert(details_val);
            
            if(details_val == "Yes" || details_val == "Other") {
                $("#int_existing_fibar_2").slideDown();
            }
            else {
                $("#int_existing_fibar_2").slideUp();
            }
        });
        // -- end hide show functionality

        // function for when link type change
        $("#pri_int_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".int_pri_layer_1_fields").slideDown(700);
                $(".int_pri_field").slideUp(700);
            }
            else {
                $(".int_pri_layer_1_fields").slideUp(700);
                $(".int_pri_field").slideDown(700);
            }
        });
        $("#rdn_int_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".int_rdn_layer_1_fields").slideDown(700);
                $(".int_rdn_field").slideUp(700);
            }
            else {
                $(".int_rdn_layer_1_fields").slideUp(700);
                $(".int_rdn_field").slideDown(700);
            }
        });

        // add remove option at fusion phase in internet form for primary --------------------
        $('#int_add_product').on( 'click', function(e){
            e.preventDefault();
            $(".int_product_price_new").clone(true).insertAfter("#int-my-id").attr('class', 'int_prodcut_price');
        });

        $("#int_remove_product").click(function(e) {
            e.preventDefault();
            $(".int_prodcut_price").last().remove();
        });
        // add remove option at fusion phase in data form for redundant
        $('#int_add_product_2').on( 'click', function(e){
            e.preventDefault();
            $(".int_product_price_new_2").clone(true).insertAfter("#int-my-id-2").attr('class', 'int_prodcut_price_2');
        });

        $("#int_remove_product_2").click(function(e) {
            e.preventDefault();
            $(".int_prodcut_price_2").last().remove();
        });
        // end add remove --------------------------------------------------------------------
		
        /****************** Primary Phase Data Submission ****************/
        $("#int-primary-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Submitted");

            // check ERT value
            /*if($("#int_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var int_date = $("#int_date").val();
            var int_advice_no = $("#int_advice_no").val();
            var int_client_name = $("#int_client_name").val();
            var int_area_code = $("#int_area_code").val();
            var int_service = $("#int_service").val();
            
            var int_ert = $("#int_ert").val();
            var int_branch = $("#int_branch").val();
            var int_address = $("#int_address").val();
            var int_imp_supervisor = $("#int_imp_supervisor").val();
            var int_design_supervisor = $("#int_design_supervisor").val();
            var int_assign = $("#int_assign").val();
            var int_marketing_person = $("#int_marketing_person").val();
            var int_contact_1 = $("#int_contact_1").val();
            var int_contact_2 = $("#int_contact_2").val();
            var int_contact_3 = $("#int_contact_3").val();
            var int_contact_4 = $("#int_contact_4").val();
            var int_contact_5 = $("#int_contact_5").val();
            var int_contact_6 = $("#int_contact_6").val();
            var int_phone_1 = $("#int_phone_1").val();
            var int_phone_2 = $("#int_phone_2").val();
            var int_phone_3 = $("#int_phone_3").val();
            var int_phone_4 = $("#int_phone_4").val();
            var int_phone_5 = $("#int_phone_5").val();
            var int_phone_6 = $("#int_phone_6").val();
            var int_email_1 = $("#int_email_1").val();
            var int_email_2 = $("#int_email_2").val();
            var int_email_3 = $("#int_email_3").val();
            var int_email_4 = $("#int_email_4").val();
            var int_email_5 = $("#int_email_5").val();
            var int_email_6 = $("#int_email_6").val();
            var int_stage_primary = $("input[type='checkbox'][name='int_stage_primary']:checked").val();
            int_stage_primary = (int_stage_primary) ? int_stage_primary : "-1";
            var int_primary_contact = $("input[type='radio'][name='int_primary_contact']:checked").val();
            int_primary_contact = (int_primary_contact) ? int_primary_contact : "-1";
            var district = $(".district").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: int_primary_phase,
                data: {
                    _token: token,
                    service_id: service_id,
                    int_date: int_date,
                    int_advice_no: int_advice_no,
                    int_client_name: int_client_name,
                    int_area_code: int_area_code,
                    int_service: int_service,

                    int_ert: int_ert,
                    int_branch: int_branch,
                    int_address: int_address,
                    int_imp_supervisor: int_imp_supervisor,
                    int_design_supervisor: int_design_supervisor,
                    int_assign: int_assign,
                    int_contact_1: int_contact_1,
                    int_contact_2: int_contact_2,
                    int_contact_3: int_contact_3,
                    int_contact_4: int_contact_4,
                    int_contact_5: int_contact_5,
                    int_contact_6: int_contact_6,
                    int_phone_1: int_phone_1,
                    int_phone_2: int_phone_2,
                    int_phone_3: int_phone_3,
                    int_phone_4: int_phone_4,
                    int_phone_5: int_phone_5,
                    int_phone_6: int_phone_6,
                    int_email_1: int_email_1,
                    int_email_2: int_email_2,
                    int_email_3: int_email_3,
                    int_email_4: int_email_4,
                    int_email_5: int_email_5,
                    int_email_6: int_email_6,
                    int_stage_primary: int_stage_primary,
                    int_marketing_person: int_marketing_person,
                    int_primary_contact: int_primary_contact,
                    district: district
                },
                success: function(data) {
                    console.log(data.last_insert_id);
                    $("#int_last_id").val(data.last_insert_id);
                    $("#int_service_data_id").val(data.service_data_id);

                    $(".modal-data").append("Internet Data Inserted Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_6").removeClass('in').addClass('collapse');
                        $("#collapse_3_7").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#int_btn_primary").prop("disabled", true);
                        $("#int_btn_design").prop("disabled", false);
                    });
                }
            });

        });


        /****************** Design Phase Data Submission ****************/
        $("#int-design-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Design Phase Submitted");

            var int_service_data_id = $("#int_service_data_id").val();
            var int_service_id = $("#service_type option:selected").attr("data-service");
            var int_attachment = $("#int_attachment").val();
            var int_pop_name = $("#int_pop_name").val();
            var int_device_name = $("#int_device_name").val();
            var int_pri_sw_port = $("#int_pri_sw_port").val();
            var int_pri_tx_rx_type = $("input[type='radio'][name='int_pri_tx_rx_type']:checked").val();
            var int_pri_fibar_plan = $("#int_pri_fibar_plan").val();
            var int_pri_existing_fiber = $("input[type='radio'][name='int_pri_existing_fiber']:checked").val();
            var int_pri_existing_fibar_details = $("#int_pri_existing_fibar_details").val();
            var int_pri_implement_as_design = $("input[type='radio'][name='int_pri_implement_as_design']:checked").val();
            var int_pri_design_etr = $("#int_pri_design_etr").val();
            var int_pri_design_assign = $("#int_pri_design_assign").val();
            var int_pri_design_remarks = $("#int_pri_design_remarks").val();

            var int_rdn_attachment = $("#int_rdn_attachment").val();
            var int_rdn_pop_name = $("#int_rdn_pop_name").val();
            var int_rdn_device_name = $("#int_rdn_device_name").val();
            var int_rdn_sw_port = $("#int_rdn_sw_port").val();
            var int_rdn_tx_rx_type = $("input[type='radio'][name='int_rdn_tx_rx_type']:checked").val();
            var int_rdn_fibar_plan = $("#int_rdn_fibar_plan").val();
            var int_rdn_existing_fiber = $("input[type='radio'][name='int_rdn_existing_fiber']:checked").val();
            var int_rdn_existing_fibar_details = $("#int_rdn_existing_fibar_details").val();
            var int_rdn_implement_as_design = $("input[type='radio'][name='int_rdn_implement_as_design']:checked").val();
            var int_rdn_design_etr = $("#int_rdn_design_etr").val();
            var int_rdn_design_assign = $("#int_rdn_design_assign").val();
            var int_rdn_design_remarks = $("#int_rdn_design_remarks").val();

            // sw ip
            var int_pri_sw_ip = $("#int_pop_name").find(':selected').attr('int-pri-ip');
            var int_rdn_sw_ip = $("#int_rdn_pop_name").find(':selected').attr('int-rdn-ip');

            var int_stage_design = $("input[type='checkbox'][name='int_stage_design']:checked").val();
            int_stage_design = (int_stage_design) ? int_stage_design : "-1";
            var customer_id = $("#int_last_id").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: int_design_phase,
                data: {
                    _token: token,
                    int_pri_sw_ip: int_pri_sw_ip,
                    int_rdn_sw_ip: int_rdn_sw_ip,
                    
                    service_data_id: int_service_data_id,
                    service_id: int_service_id,
                    int_pop_name: int_pop_name,
                    int_device_name: int_device_name,
                    int_pri_sw_port: int_pri_sw_port,
                    int_pri_tx_rx_type: int_pri_tx_rx_type,
                    int_pri_fibar_plan: int_pri_fibar_plan,
                    int_pri_existing_fiber: int_pri_existing_fiber,
                    int_pri_existing_fibar_details: int_pri_existing_fibar_details,
                    int_pri_implement_as_design: int_pri_implement_as_design,
                    int_pri_design_etr: int_pri_design_etr,
                    int_pri_design_assign: int_pri_design_assign,
                    int_pri_design_remarks: int_pri_design_remarks,

                    int_rdn_pop_name: int_rdn_pop_name,
                    int_rdn_device_name: int_rdn_device_name,
                    int_rdn_sw_port: int_rdn_sw_port,
                    int_rdn_tx_rx_type: int_rdn_tx_rx_type,
                    int_rdn_fibar_plan: int_rdn_fibar_plan,
                    int_rdn_existing_fiber: int_rdn_existing_fiber,
                    int_rdn_existing_fibar_details: int_rdn_existing_fibar_details,
                    int_rdn_implement_as_design: int_rdn_implement_as_design,
                    int_rdn_design_etr: int_rdn_design_etr,
                    int_rdn_design_assign: int_rdn_design_assign,
                    int_rdn_design_remarks: int_rdn_design_remarks,

                    customer_id: customer_id,
                    int_stage_design: int_stage_design,
                    int_attachment: int_attachment,
                    int_rdn_attachment: int_rdn_attachment
                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_7").removeClass('in').addClass('collapse');
                        $("#collapse_3_8").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#data_btn_design").prop("disabled", true);
                        $("#int_btn_cable").prop("disabled", false);
                    });
                }
            });


        });


        /****************** Cable Work Data Submission ****************/
        $("#int-cable-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Cable Phase Submitted");

            // check ERT value
            /*if($("#int_cable_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var int_service_data_id = $("#int_service_data_id").val();
            var int_service_id = $("#service_type option:selected").attr("data-service");
            var int_pri_fiber_core = $("#int_pri_fiber_core").val();
            var int_pri_core_length = $("#int_pri_core_length").val();
            var int_pri_cable_reading = $("#int_pri_cable_reading").val();
            var int_pri_cable_work_ert = $("#int_pri_cable_work_ert").val();
            var int_pri_cable_work_done_by = $("#int_pri_cable_work_done_by").val();
            var int_pri_supervised_by = $("#int_pri_supervised_by").val();
            var int_pri_cable_work_assign = $("#int_pri_cable_work_assign").val();

            var int_rdn_fiber_core = $("#int_rdn_fiber_core").val();
            var int_rdn_core_length = $("#int_rdn_core_length").val();
            var int_rdn_cable_reading = $("#int_rdn_cable_reading").val();
            var int_rdn_cable_work_ert = $("#int_rdn_cable_work_ert").val();
            var int_rdn_cable_work_done_by = $("#int_rdn_cable_work_done_by").val();
            var int_rdn_supervised_by = $("#int_rdn_supervised_by").val();
            var int_rdn_cable_work_assign = $("#int_rdn_cable_work_assign").val();

            var customer_id = $("#int_last_id").val();
            var int_stage_cable = $("input[type='checkbox'][name='int_stage_cable']:checked").val();
            int_stage_cable = (int_stage_cable) ? int_stage_cable : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: int_cable_phase,
                data: {
                    _token: token,
                    service_data_id: int_service_data_id,
                    service_id: int_service_id,
                    int_pri_fiber_core: int_pri_fiber_core,
                    int_pri_core_length: int_pri_core_length,
                    int_pri_cable_reading: int_pri_cable_reading,
                    int_pri_cable_work_ert: int_pri_cable_work_ert,
                    int_pri_cable_work_done_by: int_pri_cable_work_done_by,
                    int_pri_supervised_by: int_pri_supervised_by,
                    int_pri_cable_work_assign: int_pri_cable_work_assign,

                    int_rdn_fiber_core: int_rdn_fiber_core,
                    int_rdn_core_length: int_rdn_core_length,
                    int_rdn_cable_reading: int_rdn_cable_reading,
                    int_rdn_cable_work_ert: int_rdn_cable_work_ert,
                    int_rdn_cable_work_done_by: int_rdn_cable_work_done_by,
                    int_rdn_supervised_by: int_rdn_supervised_by,
                    int_rdn_cable_work_assign: int_rdn_cable_work_assign,

                    int_stage_cable: int_stage_cable,
                    customer_id: customer_id

                },
                success: function(data) {
                    // console.log(data.last_insert_id);
                    // $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_8").removeClass('in').addClass('collapse');
                        $("#collapse_3_9").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#int_btn_cable").prop("disabled", true);
                        $("#int_btn_fusion").removeAttr("disabled", false);
                    });
                }
            });

        });


        /****************** Fusion Work Data Submission ****************/
        $("input[type='radio'][name='int_pri_dist_boom_cable']").on("change", function() {
            if($("input[type='radio'][name='int_pri_dist_boom_cable']:checked").val() == 'Yes') {
                $("#int_pri_dist_boom_cable_details").slideDown();
            }
            else {
                $("#int_pri_dist_boom_cable_details").slideUp();
            }
        });
        $("input[type='radio'][name='int_rdn_dist_boom_cable']").on("change", function() {
            if($("input[type='radio'][name='int_rdn_dist_boom_cable']:checked").val() == 'Yes') {
                $("#int_rdn_dist_boom_cable_details").slideDown();
            }
            else {
                $("#int_rdn_dist_boom_cable_details").slideUp();
            }
        });

        $("#int-fusion-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            /*if($("#int_fusion_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var int_service_data_id = $("#int_service_data_id").val();
            var service_id = $("#service_type option:selected").attr("data-service");
            var int_pri_fpc_tag = $("input[type='radio'][name='int_pri_fpc_tag']:checked").val();
            var int_pri_utp_tag = $("input[type='radio'][name='int_pri_utp_tag']:checked").val();
            var int_pri_ifc_nos = $("#int_pri_ifc_nos").val();
            var int_pri_dist_boom_cable = $("input[type='radio'][name='int_pri_dist_boom_cable']:checked").val();
            var int_pri_dbx_fusion_by = $("#int_pri_dbx_fusion_by").val();
            var int_pri_cp_fusion_by = $("#int_pri_cp_fusion_by").val();
            var int_pri_other_fusion_by = $("#int_pri_other_fusion_by").val();
            var int_pri_fusion_work_ert = $("#int_pri_fusion_work_ert").val();
            var int_pri_fusion_imp_supervisior = $("#int_pri_fusion_imp_supervisior").val();
            var int_pri_fusion_tec_supervisor = $("#int_pri_fusion_tec_supervisor").val();
            var int_pri_fusion_work_assign = $("#int_pri_fusion_work_assign").val();
            var int_pri_dist_boom_cable_details = $("#int_pri_dist_boom_cable_details").val();
            var device_name = $(".int_device_name_1").map(function() {
                return $(this).val();
            });
            var int_device_name_1 = (device_name[0]) ? device_name[0] : "";
            var int_device_name_2 = (device_name[1]) ? device_name[1] : "";
            var int_device_name_3 = (device_name[2]) ? device_name[2] : "";
            var int_device_name_4 = (device_name[3]) ? device_name[3] : "";
            var model_name = $(".int_device_model_1").map(function() {
                return $(this).val();
            });
            var int_device_model_1 = (model_name[0]) ? model_name[0] : "";
            var int_device_model_2 = (model_name[1]) ? model_name[1] : "";
            var int_device_model_3 = (model_name[2]) ? model_name[2] : "";
            var int_device_model_4 = (model_name[3]) ? model_name[3] : "";

            var int_rdn_fpc_tag = $("input[type='radio'][name='int_rdn_fpc_tag']:checked").val();
            var int_rdn_utp_tag = $("input[type='radio'][name='int_rdn_utp_tag']:checked").val();
            var int_rdn_ifc_nos = $("#int_rdn_ifc_nos").val();
            var int_rdn_dist_boom_cable = $("input[type='radio'][name='int_rdn_dist_boom_cable']:checked").val();
            var int_rdn_dbx_fusion_by = $("#int_rdn_dbx_fusion_by").val();
            var int_rdn_cp_fusion_by = $("#int_rdn_cp_fusion_by").val();
            var int_rdn_other_fusion_by = $("#int_rdn_other_fusion_by").val();
            var int_rdn_fusion_work_ert = $("#int_rdn_fusion_work_ert").val();
            var int_rdn_fusion_imp_supervisior = $("#int_rdn_fusion_imp_supervisior").val();
            var int_rdn_fusion_tec_supervisor = $("#int_rdn_fusion_tec_supervisor").val();
            var int_rdn_fusion_work_assign = $("#int_rdn_fusion_work_assign").val();
            var int_rdn_dist_boom_cable_details = $("#int_rdn_dist_boom_cable_details").val();
            var device_name_2 = $(".int_device_name_2").map(function() {
                return $(this).val();
            });
            var int_device_name_5 = (device_name_2[0]) ? device_name_2[0] : "";
            var int_device_name_6 = (device_name_2[1]) ? device_name_2[1] : "";
            var int_device_name_7 = (device_name_2[2]) ? device_name_2[2] : "";
            var int_device_name_8 = (device_name_2[3]) ? device_name_2[3] : "";
            var model_name_2 = $(".int_device_model_2").map(function() {
                return $(this).val();
            });
            var int_device_model_5 = (model_name_2[0]) ? model_name_2[0] : "";
            var int_device_model_6 = (model_name_2[1]) ? model_name_2[1] : "";
            var int_device_model_7 = (model_name_2[2]) ? model_name_2[2] : "";
            var int_device_model_8 = (model_name_2[3]) ? model_name_2[3] : "";

            var customer_id = $("#int_last_id").val();
            var int_stage_fusion = $("input[type='checkbox'][name='int_stage_fusion']:checked").val();
            int_stage_fusion = (int_stage_fusion) ? int_stage_fusion : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: int_fusion_phase,
                data: {
                    _token: token,
                    service_data_id: int_service_data_id,
                    service_id: service_id,
                    int_pri_fpc_tag: int_pri_fpc_tag,
                    int_pri_utp_tag: int_pri_utp_tag,
                    int_pri_ifc_nos: int_pri_ifc_nos,
                    int_pri_dist_boom_cable: int_pri_dist_boom_cable,
                    int_pri_dbx_fusion_by: int_pri_dbx_fusion_by,
                    int_pri_cp_fusion_by: int_pri_cp_fusion_by,
                    int_pri_other_fusion_by: int_pri_other_fusion_by,
                    int_pri_fusion_work_ert: int_pri_fusion_work_ert,
                    int_pri_fusion_imp_supervisior: int_pri_fusion_imp_supervisior,
                    int_pri_fusion_tec_supervisor: int_pri_fusion_tec_supervisor,
                    int_pri_fusion_work_assign: int_pri_fusion_work_assign,
                    int_pri_dist_boom_cable_details: int_pri_dist_boom_cable_details,
                    int_device_name_1: int_device_name_1,
                    int_device_name_2: int_device_name_2,
                    int_device_name_3: int_device_name_3,
                    int_device_name_4: int_device_name_4,
                    int_device_model_1: int_device_model_1,
                    int_device_model_2: int_device_model_2,
                    int_device_model_3: int_device_model_3,
                    int_device_model_4: int_device_model_4,

                    int_rdn_fpc_tag: int_rdn_fpc_tag,
                    int_rdn_utp_tag: int_rdn_utp_tag,
                    int_rdn_ifc_nos: int_rdn_ifc_nos,
                    int_rdn_dist_boom_cable: int_rdn_dist_boom_cable,
                    int_rdn_dbx_fusion_by: int_rdn_dbx_fusion_by,
                    int_rdn_cp_fusion_by: int_rdn_cp_fusion_by,
                    int_rdn_other_fusion_by: int_rdn_other_fusion_by,
                    int_rdn_fusion_work_ert: int_rdn_fusion_work_ert,
                    int_rdn_fusion_imp_supervisior: int_rdn_fusion_imp_supervisior,
                    int_rdn_fusion_tec_supervisor: int_rdn_fusion_tec_supervisor,
                    int_rdn_fusion_work_assign: int_rdn_fusion_work_assign,
                    int_rdn_dist_boom_cable_details: int_rdn_dist_boom_cable_details,
                    int_device_name_5: int_device_name_5,
                    int_device_name_6: int_device_name_6,
                    int_device_name_7: int_device_name_7,
                    int_device_name_8: int_device_name_8,
                    int_device_model_5: int_device_model_5,
                    int_device_model_6: int_device_model_6,
                    int_device_model_7: int_device_model_7,
                    int_device_model_8: int_device_model_8,

                    int_stage_fusion: int_stage_fusion,
                    customer_id: customer_id

                },
                success: function(data) {
                    // console.log(data.last_insert_id);
                    // $("#last_id").val(data.last_insert_id);

                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_9").removeClass('in').addClass('collapse');
                        $("#collapse_3_10").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#int_btn_fusion").prop("disabled", true);
                        $("#int_btn_link").removeAttr("disabled", false);
                    });
                }
            });

        });


        /****************** Link Information Data Submission ****************/
        $("input[type='checkbox'][name='int_pri_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='int_pri_link_monitoring']:checked").val()) {
                $("#int-schedule-days").slideDown();
            }
            else {
                $("#int-schedule-days").slideUp();
            }
        });
        $("input[type='checkbox'][name='int_rdn_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='int_rdn_link_monitoring']:checked").val()) {
                $("#int-schedule-days-2").slideDown();
            }
            else {
                $("#int-schedule-days-2").slideUp();
            }
        });
        $("#int-link-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            if($("#int_link_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }

            // getting all form data
            var int_service_data_id = $("#int_service_data_id").val();
            var service_id = $("#service_type option:selected").attr("data-service");
            var int_cfg_attachment = $("#int_cfg_attachment").val();
            var int_pri_ip = $("#int_pri_ip").val();
            var int_pri_sm = $("#int_pri_sm").val();
            var int_pri_gw = $("#int_pri_gw").val();
            var int_pri_valid_id = $("#int_pri_valid_id").val();
            var int_pri_bw = $("#int_pri_bw").val();
            var int_pri_routed_ip = $("#int_pri_routed_ip").val();
            var int_pri_cp_ip = $("#int_pri_cp_ip").val();
            var int_pri_radio_slave_ip = $("#int_pri_radio_slave_ip").val();
            var int_pri_radio_master_ip = $("#int_pri_radio_master_ip").val();
            var int_pri_host_group = $("#int_pri_host_group").val();
            var int_pri_monitoring_ip = $("#int_pri_monitoring_ip").val();
            var int_pri_link_work_assign = $("#int_pri_link_work_assign").val();
            var int_pri_link_imp_supervisor = $("#int_pri_link_imp_supervisor").val();
            var int_pri_link_work_ert = $("#int_pri_link_work_ert").val();
            var int_pri_link_tec_supervisor = $("#int_pri_link_tec_supervisor").val();
            var int_pri_link_remarks = $("#int_pri_link_remarks").val();
            var int_pri_ac_status = $("#int_pri_ac_status").val();
            var int_pri_signature_tec = $("#int_pri_signature_tec").val();
            var int_pri_signature_imp = $("#int_pri_signature_imp").val();
            var int_pri_link_work_assign_2 = $("#int_pri_link_work_assign_2").val();
            var int_pri_commissioning_date = $("#int_pri_commissioning_date").val();
            var int_pri_signature_design = $("#int_pri_signature_design").val();
            var int_pri_signature_unit_head = $("#int_pri_signature_unit_head").val();
            var int_pri_link_monitoring = $("input[type='checkbox'][name='int_pri_link_monitoring']:checked").val();
            int_pri_link_monitoring = (int_pri_link_monitoring) ? int_pri_link_monitoring : "-1";
            if(int_pri_link_monitoring != '-1') {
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

            var int_cfg_attachment_2 = $("#int_cfg_attachment_2").val();
            var int_rdn_ip = $("#int_rdn_ip").val();
            var int_rdn_sm = $("#int_rdn_sm").val();
            var int_rdn_gw = $("#int_rdn_gw").val();
            var int_rdn_valid_id = $("#int_rdn_valid_id").val();
            var int_rdn_bw = $("#int_rdn_bw").val();
            var int_rdn_routed_ip = $("#int_rdn_routed_ip").val();
            var int_rdn_cp_ip = $("#int_rdn_cp_ip").val();
            var int_rdn_radio_slave_ip = $("#int_rdn_radio_slave_ip").val();
            var int_rdn_radio_master_ip = $("#int_rdn_radio_master_ip").val();
            var int_rdn_host_group = $("#int_rdn_host_group").val();
            var int_rdn_monitoring_ip = $("#int_rdn_monitoring_ip").val();
            var int_rdn_link_work_assign = $("#int_rdn_link_work_assign").val();
            var int_rdn_link_imp_supervisor = $("#int_rdn_link_imp_supervisor").val();
            var int_rdn_link_work_ert = $("#int_rdn_link_work_ert").val();
            var int_rdn_link_tec_supervisor = $("#int_rdn_link_tec_supervisor").val();
            var int_rdn_link_remarks = $("#int_rdn_link_remarks").val();
            var int_rdn_ac_status = $("#int_rdn_ac_status").val();
            var int_rdn_signature_tec = $("#int_rdn_signature_tec").val();
            var int_rdn_signature_imp = $("#int_rdn_signature_imp").val();
            var int_rdn_link_work_assign_2 = $("#int_rdn_link_work_assign_2").val();
            var int_rdn_commissioning_date = $("#int_rdn_commissioning_date").val();
            var int_rdn_signature_design = $("#int_rdn_signature_design").val();
            var int_rdn_signature_unit_head = $("#int_rdn_signature_unit_head").val();
            var int_rdn_link_monitoring = $("input[type='checkbox'][name='int_rdn_link_monitoring']:checked").val();
            int_rdn_link_monitoring = (int_rdn_link_monitoring) ? int_rdn_link_monitoring : "-1";
            if(int_rdn_link_monitoring != '-1') {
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
            var pri_int_link_type = $("#pri_int_link_type").val();
            var rdn_int_link_type = $("#rdn_int_link_type").val();

            // new fields when layer_1 selected
            var int_pri_source_location = $("#int_pri_source_location").val();
            var int_pri_destination_location = $("#int_pri_destination_location").val();
            var int_pri_link_provider = $("#int_pri_link_provider").val();
            var int_rdn_source_location = $("#int_rdn_source_location").val();
            var int_rdn_destination_location = $("#int_rdn_destination_location").val();
            var int_rdn_link_provider = $("#int_rdn_link_provider").val();

            // bw type
            var int_pri_bw_type = $("#int_pri_bw_type").val();
            var int_rdn_bw_type = $("#int_rdn_bw_type").val();

            var customer_id = $("#int_last_id").val();
            var int_stage_link = $("input[type='checkbox'][name='int_stage_link']:checked").val();
            int_stage_link = (int_stage_link) ? int_stage_link : "-1";
            //var token = "<?php echo csrf_token(); ?>";

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: int_link_phase,
                data: {
                    _token: token,
                    pri_int_link_type: pri_int_link_type,
                    rdn_int_link_type: rdn_int_link_type,

                    int_pri_source_location: int_pri_source_location,
                    int_pri_destination_location: int_pri_destination_location,
                    int_pri_link_provider: int_pri_link_provider,
                    int_rdn_source_location: int_rdn_source_location,
                    int_rdn_destination_location: int_rdn_destination_location,
                    int_rdn_link_provider: int_rdn_link_provider,

                    int_pri_bw_type: int_pri_bw_type,
                    int_rdn_bw_type: int_rdn_bw_type,

                    service_data_id: int_service_data_id,
                    service_id: service_id,
                    customer_id: customer_id,
                    int_cfg_attachment: int_cfg_attachment,
                    int_pri_ip: int_pri_ip,
                    int_pri_sm: int_pri_sm,
                    int_pri_gw: int_pri_gw,
                    int_pri_valid_id: int_pri_valid_id,
                    int_pri_bw: int_pri_bw,
                    int_pri_routed_ip: int_pri_routed_ip,
                    int_pri_cp_ip: int_pri_cp_ip,
                    int_pri_radio_slave_ip: int_pri_radio_slave_ip,
                    int_pri_radio_master_ip: int_pri_radio_master_ip,
                    int_pri_host_group: int_pri_host_group,
                    int_pri_monitoring_ip: int_pri_monitoring_ip,
                    int_pri_link_work_assign: int_pri_link_work_assign,
                    int_pri_link_imp_supervisor: int_pri_link_imp_supervisor,
                    int_pri_link_work_ert: int_pri_link_work_ert,
                    int_pri_link_tec_supervisor: int_pri_link_tec_supervisor,
                    int_pri_link_remarks: int_pri_link_remarks,
                    int_pri_ac_status: int_pri_ac_status,
                    int_pri_signature_tec: int_pri_signature_tec,
                    int_pri_signature_imp: int_pri_signature_imp,
                    int_pri_link_work_assign_2: int_pri_link_work_assign_2,
                    int_pri_commissioning_date: int_pri_commissioning_date,
                    int_pri_signature_design: int_pri_signature_design,
                    int_pri_signature_unit_head: int_pri_signature_unit_head,
                    int_pri_link_monitoring: int_pri_link_monitoring,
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

                    int_cfg_attachment_2: int_cfg_attachment_2,
                    int_rdn_ip: int_rdn_ip,
                    int_rdn_sm: int_rdn_sm,
                    int_rdn_gw: int_rdn_gw,
                    int_rdn_valid_id: int_rdn_valid_id,
                    int_rdn_bw: int_rdn_bw,
                    int_rdn_routed_ip: int_rdn_routed_ip,
                    int_rdn_cp_ip: int_rdn_cp_ip,
                    int_rdn_radio_slave_ip: int_rdn_radio_slave_ip,
                    int_rdn_radio_master_ip: int_rdn_radio_master_ip,
                    int_rdn_host_group: int_rdn_host_group,
                    int_rdn_monitoring_ip: int_rdn_monitoring_ip,
                    int_rdn_link_work_assign: int_rdn_link_work_assign,
                    int_rdn_link_imp_supervisor: int_rdn_link_imp_supervisor,
                    int_rdn_link_work_ert: int_rdn_link_work_ert,
                    int_rdn_link_tec_supervisor: int_rdn_link_tec_supervisor,
                    int_rdn_link_remarks: int_rdn_link_remarks,
                    int_rdn_ac_status: int_rdn_ac_status,
                    int_rdn_signature_tec: int_rdn_signature_tec,
                    int_rdn_signature_imp: int_rdn_signature_imp,
                    int_rdn_link_work_assign_2: int_rdn_link_work_assign_2,
                    int_rdn_commissioning_date: int_rdn_commissioning_date,
                    int_rdn_signature_design: int_rdn_signature_design,
                    int_rdn_signature_unit_head: int_rdn_signature_unit_head,
                    int_rdn_link_monitoring: int_rdn_link_monitoring,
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