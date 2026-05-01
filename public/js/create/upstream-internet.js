        // file upload int primary
        $(document).on('change', '#upstream_file', function() {
            var property = document.getElementById("upstream_file").files[0];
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
                    url: upstream_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upstream_upload_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upstream_upload_file").html(data.data_view_file);
                        $("#upstream_attachment").val(data.data_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_upstream_file_upload").on("click", function(e) {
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
                                    $("#upstream_upload_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upstream_upload_file").html("");
                                    $("#upstream_attachment").val("");
                                    $("#upstream_file").val("");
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
        $(document).on('change', '#upstream_file_2', function() {
            var property = document.getElementById("upstream_file_2").files[0];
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
                    url: upstream_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upstream_upload_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upstream_upload_file_2").html(data.data_view_file);
                        $("#upstream_rdn_attachment").val(data.data_file_name);

                        // additional code

                        $("a.remove_upstream_file_upload").on("click", function(e) {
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
                                    $("#upstream_upload_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upstream_upload_file_2").html("");
                                    $("#upstream_rdn_attachment").val("");
                                    $("#upstream_file_2").val("");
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
        $(document).on('change', '#upstream_cfg_file', function() {

            var property = document.getElementById("upstream_cfg_file").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file for internet");
                $('#upstream_cfg_file').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#upstream_cfg_file').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: upstream_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upstream_upload_cfg_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upstream_upload_cfg_file").html(data.upstream_view_file);
                        $("#upstream_cfg_attachment").val(data.upstream_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_upstream_cfg_upload").on("click", function(e) {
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
                                    $("#upstream_upload_cfg_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upstream_upload_cfg_file").html("");
                                    $("#upstream_cfg_attachment").val("");
                                    $("#upstream_cfg_file").val("");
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
        $(document).on('change', '#upstream_cfg_file_2', function() {
            var property = document.getElementById("upstream_cfg_file_2").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file");
                $('#upstream_cfg_file_2').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#upstream_cfg_file_2').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: upstream_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#upstream_upload_cfg_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#upstream_upload_cfg_file_2").html(data.upstream_view_file);
                        $("#upstream_cfg_attachment_2").val(data.data_file_name);
                        // console.log(data);

                        // additional code

                        $("a.remove_upstream_cfg_upload").on("click", function(e) {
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
                                    $("#upstream_upload_cfg_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#upstream_upload_cfg_file_2").html("");
                                    $("#upstream_cfg_attachment_2").val("");
                                    $("#upstream_cfg_file_2").val("");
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
        $('#upstream_add_product').on( 'click', function(e){
            e.preventDefault();
            $(".upstream_product_price_new").clone(true).insertAfter("#upstream-my-id").attr('class', 'upstream_prodcut_price');
        });

        $("#upstream_remove_product").click(function(e) {
            e.preventDefault();
            $(".upstream_prodcut_price").last().remove();
        });
        // add remove option at fusion phase in data form for redundant
        $('#upstream_add_product_2').on( 'click', function(e){
            e.preventDefault();
            $(".upstream_product_price_new_2").clone(true).insertAfter("#upstream-my-id-2").attr('class', 'upstream_prodcut_price_2');
        });

        $("#upstream_remove_product_2").click(function(e) {
            e.preventDefault();
            $(".upstream_prodcut_price_2").last().remove();
        });
        // end add remove --------------------------------------------------------------------
        
        // function for when link type change
        $("#pri_upstream_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".upstream_pri_layer_1_fields").slideDown(700);
                $(".upstream_pri_field").slideUp(700);
            }
            else {
                $(".upstream_pri_layer_1_fields").slideUp(700);
                $(".upstream_pri_field").slideDown(700);
            }
        });
        $("#rdn_upstream_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".upstream_rdn_layer_1_fields").slideDown(700);
                $(".upstream_rdn_field").slideUp(700);
                
            }
            else {
                $(".upstream_rdn_layer_1_fields").slideUp(700);
                $(".upstream_rdn_field").slideDown(700);
            }
        });
		
        /****************** Primary Phase Data Submission ****************/
        $("#upstream-primary-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Submitted");

            // check ERT value
            /*if($("#upstream_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var upstream_date = $("#upstream_date").val();
            var upstream_client_name = $("#upstream_client_name").val();
            var upstream_area_code = $("#upstream_area_code").val();
            var upstream_service = $("#upstream_service").val();
            
            var upstream_ert = $("#upstream_ert").val();
            var upstream_address = $("#upstream_address").val();
            var upstream_imp_supervisor = $("#upstream_imp_supervisor").val();
            var upstream_design_supervisor = $("#upstream_design_supervisor").val();
            var upstream_assign = $("#upstream_assign").val();
            var upstream_contact_1 = $("#upstream_contact_1").val();
            var upstream_contact_2 = $("#upstream_contact_2").val();
            var upstream_contact_3 = $("#upstream_contact_3").val();
            var upstream_contact_4 = $("#upstream_contact_4").val();
            var upstream_contact_5 = $("#upstream_contact_5").val();
            var upstream_contact_6 = $("#upstream_contact_6").val();
            var upstream_phone_1 = $("#upstream_phone_1").val();
            var upstream_phone_2 = $("#upstream_phone_2").val();
            var upstream_phone_3 = $("#upstream_phone_3").val();
            var upstream_phone_4 = $("#upstream_phone_4").val();
            var upstream_phone_5 = $("#upstream_phone_5").val();
            var upstream_phone_6 = $("#upstream_phone_6").val();
            var upstream_email_1 = $("#upstream_email_1").val();
            var upstream_email_2 = $("#upstream_email_2").val();
            var upstream_email_3 = $("#upstream_email_3").val();
            var upstream_email_4 = $("#upstream_email_4").val();
            var upstream_email_5 = $("#upstream_email_5").val();
            var upstream_email_6 = $("#upstream_email_6").val();
            var upstream_stage_primary = $("input[type='checkbox'][name='upstream_stage_primary']:checked").val();
            upstream_stage_primary = (upstream_stage_primary) ? upstream_stage_primary : "-1";
            var upstream_primary_contact = $("input[type='radio'][name='upstream_primary_contact']:checked").val();
            upstream_primary_contact = (upstream_primary_contact) ? upstream_primary_contact : "-1";
            var district = $(".district").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: upstream_primary_phase,
                data: {
                    _token: token,
                    service_id: service_id,
                    upstream_date: upstream_date,
                    upstream_client_name: upstream_client_name,
                    upstream_area_code: upstream_area_code,
                    upstream_service: upstream_service,
                    
                    upstream_ert: upstream_ert,
                    upstream_address: upstream_address,
                    upstream_imp_supervisor: upstream_imp_supervisor,
                    upstream_design_supervisor: upstream_design_supervisor,
                    upstream_assign: upstream_assign,
                    upstream_contact_1: upstream_contact_1,
                    upstream_contact_2: upstream_contact_2,
                    upstream_contact_3: upstream_contact_3,
                    upstream_contact_4: upstream_contact_4,
                    upstream_contact_5: upstream_contact_5,
                    upstream_contact_6: upstream_contact_6,
                    upstream_phone_1: upstream_phone_1,
                    upstream_phone_2: upstream_phone_2,
                    upstream_phone_3: upstream_phone_3,
                    upstream_phone_4: upstream_phone_4,
                    upstream_phone_5: upstream_phone_5,
                    upstream_phone_6: upstream_phone_6,
                    upstream_email_1: upstream_email_1,
                    upstream_email_2: upstream_email_2,
                    upstream_email_3: upstream_email_3,
                    upstream_email_4: upstream_email_4,
                    upstream_email_5: upstream_email_5,
                    upstream_email_6: upstream_email_6,
                    upstream_stage_primary: upstream_stage_primary,
                    upstream_primary_contact: upstream_primary_contact,
                    district: district
                },
                success: function(data) {
                    console.log(data.last_insert_id);
                    $("#upstream_last_id").val(data.last_insert_id);
                    $("#upstream_service_data_id").val(data.service_data_id);

                    $(".modal-data").append("Upstream Internet Data Inserted Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_25").removeClass('in').addClass('collapse');
                        $("#collapse_3_26").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#upstream_btn_primary").prop("disabled", true);
                        $("#upstream_btn_design").prop("disabled", false);
                    });
                }
            });

        });


        /****************** Design Phase Data Submission ****************/
        $("#upstream-design-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Design Phase Submitted");

            var upstream_service_data_id = $("#upstream_service_data_id").val();
            var upstream_service_id = $("#service_type option:selected").attr("data-service");
            var upstream_attachment = $("#upstream_attachment").val();
            var upstream_pop_name = $("#upstream_pop_name").val();
            var upstream_device_name = $("#upstream_device_name").val();
            var upstream_pri_sw_port = $("#upstream_pri_sw_port").val();
            var upstream_pri_tx_rx_type = $("input[type='radio'][name='upstream_pri_tx_rx_type']:checked").val();
            var upstream_pri_fibar_plan = $("#upstream_pri_fibar_plan").val();
            var upstream_pri_existing_fiber = $("input[type='radio'][name='upstream_pri_existing_fiber']:checked").val();
            var upstream_pri_existing_fibar_details = $("#upstream_pri_existing_fibar_details").val();
            var upstream_pri_implement_as_design = $("input[type='radio'][name='upstream_pri_implement_as_design']:checked").val();
            var upstream_pri_design_etr = $("#upstream_pri_design_etr").val();
            var upstream_pri_design_assign = $("#upstream_pri_design_assign").val();
            var upstream_pri_design_remarks = $("#upstream_pri_design_remarks").val();

            var upstream_rdn_attachment = $("#upstream_rdn_attachment").val();
            var upstream_rdn_pop_name = $("#upstream_rdn_pop_name").val();
            var upstream_rdn_device_name = $("#upstream_rdn_device_name").val();
            var upstream_rdn_sw_port = $("#upstream_rdn_sw_port").val();
            var upstream_rdn_tx_rx_type = $("input[type='radio'][name='upstream_rdn_tx_rx_type']:checked").val();
            var upstream_rdn_fibar_plan = $("#upstream_rdn_fibar_plan").val();
            var upstream_rdn_existing_fiber = $("input[type='radio'][name='upstream_rdn_existing_fiber']:checked").val();
            var upstream_rdn_existing_fibar_details = $("#upstream_rdn_existing_fibar_details").val();
            var upstream_rdn_implement_as_design = $("input[type='radio'][name='upstream_rdn_implement_as_design']:checked").val();
            var upstream_rdn_design_etr = $("#upstream_rdn_design_etr").val();
            var upstream_rdn_design_assign = $("#upstream_rdn_design_assign").val();
            var upstream_rdn_design_remarks = $("#upstream_rdn_design_remarks").val();

            // sw ip
            var upstream_pri_sw_ip = $("#upstream_pop_name").find(':selected').attr('upstream-pri-ip');
            var upstream_rdn_sw_ip = $("#upstream_rdn_pop_name").find(':selected').attr('upstream-rdn-ip');

            var upstream_stage_design = $("input[type='checkbox'][name='upstream_stage_design']:checked").val();
            upstream_stage_design = (upstream_stage_design) ? upstream_stage_design : "-1";
            var customer_id = $("#upstream_last_id").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: upstream_design_phase,
                data: {
                    _token: token,

                    upstream_pri_sw_ip: upstream_pri_sw_ip,
                    upstream_rdn_sw_ip: upstream_rdn_sw_ip,

                    service_data_id: upstream_service_data_id,
                    service_id: upstream_service_id,
                    upstream_pop_name: upstream_pop_name,
                    upstream_device_name: upstream_device_name,
                    upstream_pri_sw_port: upstream_pri_sw_port,
                    upstream_pri_tx_rx_type: upstream_pri_tx_rx_type,
                    upstream_pri_fibar_plan: upstream_pri_fibar_plan,
                    upstream_pri_existing_fiber: upstream_pri_existing_fiber,
                    upstream_pri_existing_fibar_details: upstream_pri_existing_fibar_details,
                    upstream_pri_implement_as_design: upstream_pri_implement_as_design,
                    upstream_pri_design_etr: upstream_pri_design_etr,
                    upstream_pri_design_assign: upstream_pri_design_assign,
                    upstream_pri_design_remarks: upstream_pri_design_remarks,

                    upstream_rdn_pop_name: upstream_rdn_pop_name,
                    upstream_rdn_device_name: upstream_rdn_device_name,
                    upstream_rdn_sw_port: upstream_rdn_sw_port,
                    upstream_rdn_tx_rx_type: upstream_rdn_tx_rx_type,
                    upstream_rdn_fibar_plan: upstream_rdn_fibar_plan,
                    upstream_rdn_existing_fiber: upstream_rdn_existing_fiber,
                    upstream_rdn_existing_fibar_details: upstream_rdn_existing_fibar_details,
                    upstream_rdn_implement_as_design: upstream_rdn_implement_as_design,
                    upstream_rdn_design_etr: upstream_rdn_design_etr,
                    upstream_rdn_design_assign: upstream_rdn_design_assign,
                    upstream_rdn_design_remarks: upstream_rdn_design_remarks,

                    customer_id: customer_id,
                    upstream_stage_design: upstream_stage_design,
                    attachment: upstream_attachment,
                    rdn_attachment: upstream_rdn_attachment
                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_26").removeClass('in').addClass('collapse');
                        $("#collapse_3_27").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#upstream_btn_design").prop("disabled", true);
                        $("#upstream_btn_link").prop("disabled", false);
                    });
                }
            });


        });


        /****************** Link Information Data Submission ****************/
        $("input[type='checkbox'][name='upstream_pri_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='upstream_pri_link_monitoring']:checked").val()) {
                $("#upstream-schedule-days").slideDown();
            }
            else {
                $("#upstream-schedule-days").slideUp();
            }
        });
        $("input[type='checkbox'][name='upstream_rdn_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='upstream_rdn_link_monitoring']:checked").val()) {
                $("#upstream-schedule-days-2").slideDown();
            }
            else {
                $("#upstream-schedule-days-2").slideUp();
            }
        });
        $("#upstream-link-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            if($("#upstream_link_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }

            // getting all form data
            var upstream_service_data_id = $("#upstream_service_data_id").val();
            var service_id = $("#service_type option:selected").attr("data-service");
            var upstream_cfg_attachment = $("#upstream_cfg_attachment").val();
            var upstream_pri_ip = $("#upstream_pri_ip").val();
            var upstream_pri_sm = $("#upstream_pri_sm").val();
            var upstream_pri_gw = $("#upstream_pri_gw").val();
            var upstream_pri_valid_id = $("#upstream_pri_valid_id").val();
            var upstream_pri_bw = $("#upstream_pri_bw").val();
            var upstream_pri_routed_ip = $("#upstream_pri_routed_ip").val();
            var upstream_pri_cp_ip = $("#upstream_pri_cp_ip").val();
            var upstream_pri_radio_slave_ip = $("#upstream_pri_radio_slave_ip").val();
            var upstream_pri_radio_master_ip = $("#upstream_pri_radio_master_ip").val();
            var upstream_pri_host_group = $("#upstream_pri_host_group").val();
            var upstream_pri_monitoring_ip = $("#upstream_pri_monitoring_ip").val();
            var upstream_pri_link_work_assign = $("#upstream_pri_link_work_assign").val();
            var upstream_pri_link_imp_supervisor = $("#upstream_pri_link_imp_supervisor").val();
            var upstream_pri_link_work_ert = $("#upstream_pri_link_work_ert").val();
            var upstream_pri_link_tec_supervisor = $("#upstream_pri_link_tec_supervisor").val();
            var upstream_pri_link_remarks = $("#upstream_pri_link_remarks").val();
            var upstream_pri_ac_status = $("#upstream_pri_ac_status").val();
            var upstream_pri_signature_tec = $("#upstream_pri_signature_tec").val();
            var upstream_pri_signature_imp = $("#upstream_pri_signature_imp").val();
            var upstream_pri_link_work_assign_2 = $("#upstream_pri_link_work_assign_2").val();
            var upstream_pri_commissioning_date = $("#upstream_pri_commissioning_date").val();
            var upstream_pri_signature_design = $("#upstream_pri_signature_design").val();
            var upstream_pri_signature_unit_head = $("#upstream_pri_signature_unit_head").val();
            var upstream_pri_link_monitoring = $("input[type='checkbox'][name='upstream_pri_link_monitoring']:checked").val();
            upstream_pri_link_monitoring = (upstream_pri_link_monitoring) ? upstream_pri_link_monitoring : "-1";
            if(upstream_pri_link_monitoring != '-1') {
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

            var upstream_cfg_attachment_2 = $("#upstream_cfg_attachment_2").val();
            var upstream_rdn_ip = $("#upstream_rdn_ip").val();
            var upstream_rdn_sm = $("#upstream_rdn_sm").val();
            var upstream_rdn_gw = $("#upstream_rdn_gw").val();
            var upstream_rdn_valid_id = $("#upstream_rdn_valid_id").val();
            var upstream_rdn_bw = $("#upstream_rdn_bw").val();
            var upstream_rdn_routed_ip = $("#upstream_rdn_routed_ip").val();
            var upstream_rdn_cp_ip = $("#upstream_rdn_cp_ip").val();
            var upstream_rdn_radio_slave_ip = $("#upstream_rdn_radio_slave_ip").val();
            var upstream_rdn_radio_master_ip = $("#upstream_rdn_radio_master_ip").val();
            var upstream_rdn_host_group = $("#upstream_rdn_host_group").val();
            var upstream_rdn_monitoring_ip = $("#upstream_rdn_monitoring_ip").val();
            var upstream_rdn_link_work_assign = $("#upstream_rdn_link_work_assign").val();
            var upstream_rdn_link_imp_supervisor = $("#upstream_rdn_link_imp_supervisor").val();
            var upstream_rdn_link_work_ert = $("#upstream_rdn_link_work_ert").val();
            var upstream_rdn_link_tec_supervisor = $("#upstream_rdn_link_tec_supervisor").val();
            var upstream_rdn_link_remarks = $("#upstream_rdn_link_remarks").val();
            var upstream_rdn_ac_status = $("#upstream_rdn_ac_status").val();
            var upstream_rdn_signature_tec = $("#upstream_rdn_signature_tec").val();
            var upstream_rdn_signature_imp = $("#upstream_rdn_signature_imp").val();
            var upstream_rdn_link_work_assign_2 = $("#upstream_rdn_link_work_assign_2").val();
            var upstream_rdn_commissioning_date = $("#upstream_rdn_commissioning_date").val();
            var upstream_rdn_signature_design = $("#upstream_rdn_signature_design").val();
            var upstream_rdn_signature_unit_head = $("#upstream_rdn_signature_unit_head").val();
            var upstream_rdn_link_monitoring = $("input[type='checkbox'][name='upstream_rdn_link_monitoring']:checked").val();
            upstream_rdn_link_monitoring = (upstream_rdn_link_monitoring) ? upstream_rdn_link_monitoring : "-1";
            if(upstream_rdn_link_monitoring != '-1') {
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

            var pri_upstream_link_type = $("#pri_upstream_link_type").val();
            var rdn_upstream_link_type = $("#rdn_upstream_link_type").val();

            // new fields when layer_1 selected
            var upstream_pri_source_location = $("#upstream_pri_source_location").val();
            var upstream_pri_destination_location = $("#upstream_pri_destination_location").val();
            var upstream_pri_link_provider = $("#upstream_pri_link_provider").val();
            var upstream_rdn_source_location = $("#upstream_rdn_source_location").val();
            var upstream_rdn_destination_location = $("#upstream_rdn_destination_location").val();
            var upstream_rdn_link_provider = $("#upstream_rdn_link_provider").val();

            // bw type
            var upstream_pri_bw_type = $("#upstream_pri_bw_type").val();
            var upstream_rdn_bw_type = $("#upstream_rdn_bw_type").val();

            var customer_id = $("#upstream_last_id").val();
            var upstream_stage_link = $("input[type='checkbox'][name='upstream_stage_link']:checked").val();
            upstream_stage_link = (upstream_stage_link) ? upstream_stage_link : "-1";

            var upstream_device = [];
            $("input[type='text'][name='upstream_device[]']").each(function() {
                var upstream_device_val = $(this).val();
                upstream_device.push(upstream_device_val);
            });
            console.log(JSON.stringify(upstream_device));

            var upstream_interface = [];
            $("input[type='text'][name='upstream_interface[]']").each(function() {
                var upstream_interface_val = $(this).val();
                upstream_interface.push(upstream_interface_val);
            });
            console.log(JSON.stringify(upstream_interface));

            var upstream_mrtg = [];
            $("input[type='text'][name='upstream_mrtg[]']").each(function() {
                var upstream_mrtg_val = $(this).val();
                upstream_mrtg.push(upstream_mrtg_val);
            });
            console.log(JSON.stringify(upstream_mrtg));

            var upstream_remarks = [];
            $("input[type='text'][name='upstream_remarks[]']").each(function() {
                var upstream_remarks_val = $(this).val();
                upstream_remarks.push(upstream_remarks_val);
            });
            console.log(JSON.stringify(upstream_remarks));

            // ---------------------------------------------------------------------

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: upstream_link_phase,
                data: {
                    _token: token,

                    pri_upstream_link_type: pri_upstream_link_type,
                    rdn_upstream_link_type: rdn_upstream_link_type,

                    upstream_pri_source_location: upstream_pri_source_location,
                    upstream_pri_destination_location: upstream_pri_destination_location,
                    upstream_pri_link_provider: upstream_pri_link_provider,
                    upstream_rdn_source_location: upstream_rdn_source_location,
                    upstream_rdn_destination_location: upstream_rdn_destination_location,
                    upstream_rdn_link_provider: upstream_rdn_link_provider,

                    upstream_pri_bw_type: upstream_pri_bw_type,
                    upstream_rdn_bw_type: upstream_rdn_bw_type,

                    service_data_id: upstream_service_data_id,
                    service_id: service_id,
                    customer_id: customer_id,
                    upstream_cfg_attachment: upstream_cfg_attachment,
                    upstream_pri_ip: upstream_pri_ip,
                    upstream_pri_sm: upstream_pri_sm,
                    upstream_pri_gw: upstream_pri_gw,
                    upstream_pri_valid_id: upstream_pri_valid_id,
                    upstream_pri_bw: upstream_pri_bw,
                    upstream_pri_routed_ip: upstream_pri_routed_ip,
                    upstream_pri_cp_ip: upstream_pri_cp_ip,
                    upstream_pri_radio_slave_ip: upstream_pri_radio_slave_ip,
                    upstream_pri_radio_master_ip: upstream_pri_radio_master_ip,
                    upstream_pri_host_group: upstream_pri_host_group,
                    upstream_pri_monitoring_ip: upstream_pri_monitoring_ip,
                    upstream_pri_link_work_assign: upstream_pri_link_work_assign,
                    upstream_pri_link_imp_supervisor: upstream_pri_link_imp_supervisor,
                    upstream_pri_link_work_ert: upstream_pri_link_work_ert,
                    upstream_pri_link_tec_supervisor: upstream_pri_link_tec_supervisor,
                    upstream_pri_link_remarks: upstream_pri_link_remarks,
                    upstream_pri_ac_status: upstream_pri_ac_status,
                    upstream_pri_signature_tec: upstream_pri_signature_tec,
                    upstream_pri_signature_imp: upstream_pri_signature_imp,
                    upstream_pri_link_work_assign_2: upstream_pri_link_work_assign_2,
                    upstream_pri_commissioning_date: upstream_pri_commissioning_date,
                    upstream_pri_signature_design: upstream_pri_signature_design,
                    upstream_pri_signature_unit_head: upstream_pri_signature_unit_head,
                    upstream_pri_link_monitoring: upstream_pri_link_monitoring,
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

                    upstream_cfg_attachment_2: upstream_cfg_attachment_2,
                    upstream_rdn_ip: upstream_rdn_ip,
                    upstream_rdn_sm: upstream_rdn_sm,
                    upstream_rdn_gw: upstream_rdn_gw,
                    upstream_rdn_valid_id: upstream_rdn_valid_id,
                    upstream_rdn_bw: upstream_rdn_bw,
                    upstream_rdn_routed_ip: upstream_rdn_routed_ip,
                    upstream_rdn_cp_ip: upstream_rdn_cp_ip,
                    upstream_rdn_radio_slave_ip: upstream_rdn_radio_slave_ip,
                    upstream_rdn_radio_master_ip: upstream_rdn_radio_master_ip,
                    upstream_rdn_host_group: upstream_rdn_host_group,
                    upstream_rdn_monitoring_ip: upstream_rdn_monitoring_ip,
                    upstream_rdn_link_work_assign: upstream_rdn_link_work_assign,
                    upstream_rdn_link_imp_supervisor: upstream_rdn_link_imp_supervisor,
                    upstream_rdn_link_work_ert: upstream_rdn_link_work_ert,
                    upstream_rdn_link_tec_supervisor: upstream_rdn_link_tec_supervisor,
                    upstream_rdn_link_remarks: upstream_rdn_link_remarks,
                    upstream_rdn_ac_status: upstream_rdn_ac_status,
                    upstream_rdn_signature_tec: upstream_rdn_signature_tec,
                    upstream_rdn_signature_imp: upstream_rdn_signature_imp,
                    upstream_rdn_link_work_assign_2: upstream_rdn_link_work_assign_2,
                    upstream_rdn_commissioning_date: upstream_rdn_commissioning_date,
                    upstream_rdn_signature_design: upstream_rdn_signature_design,
                    upstream_rdn_signature_unit_head: upstream_rdn_signature_unit_head,
                    upstream_rdn_link_monitoring: upstream_rdn_link_monitoring,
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

                    upstream_device: upstream_device,
                    upstream_interface: upstream_interface,
                    upstream_mrtg: upstream_mrtg,
                    upstream_remarks: upstream_remarks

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

        // table two add remove functionalities
        $('#upstream_add_table_two').on( 'click', function(e) {
            e.preventDefault();

            $(".upstream_table_two").clone(true, true).insertBefore("tr#upstream_calc_2").removeAttr('id').attr('class', 'upstream_table_two_clone');
            $("tr.upstream_table_two_clone:last").each(function() {
                $("tr.upstream_table_two_clone:last input[type=text]").val("");
            });

            // now try -- Allah vorosa

        });

        $("#upstream_remove_table_two").click(function(e) {
            e.preventDefault();
            $(".upstream_table_two_clone").last().remove();
        });
        // end------------------------------------------