        // file upload int primary
        $(document).on('change', '#backbone_uplink_file', function() {
            var property = document.getElementById("backbone_uplink_file").files[0];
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
                    url: backbone_uplink_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#backbone_uplink_upload_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#backbone_uplink_upload_file").html(data.data_view_file);
                        $("#backbone_uplink_attachment").val(data.data_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_bauplink_file_upload").on("click", function(e) {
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
                                    $("#backbone_uplink_upload_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#backbone_uplink_upload_file").html("");
                                    $("#backbone_uplink_attachment").val("");
                                    $("#backbone_uplink_file").val("");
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
        $(document).on('change', '#backbone_uplink_file_2', function() {
            var property = document.getElementById("backbone_uplink_file_2").files[0];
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
                    url: backbone_uplink_file_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#backbone_uplink_upload_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#backbone_uplink_upload_file_2").html(data.data_view_file);
                        $("#backbone_uplink_rdn_attachment").val(data.data_file_name);

                        // additional code

                        $("a.remove_bauplink_file_upload").on("click", function(e) {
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
                                    $("#backbone_uplink_upload_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#backbone_uplink_upload_file_2").html("");
                                    $("#backbone_uplink_rdn_attachment").val("");
                                    $("#backbone_uplink_file_2").val("");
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
        $(document).on('change', '#backbone_uplink_cfg_file', function() {
            
            var property = document.getElementById("backbone_uplink_cfg_file").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file for internet");
                $('#backbone_uplink_cfg_file').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#backbone_uplink_cfg_file').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: backbone_uplink_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#backbone_uplink_upload_cfg_file").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#backbone_uplink_upload_cfg_file").html(data.backbone_uplink_view_file);
                        $("#backbone_uplink_cfg_attachment").val(data.backbone_uplink_file_name);
                        console.log(data);

                        // additional code

                        $("a.remove_bauplink_cfg_upload").on("click", function(e) {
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
                                    $("#backbone_uplink_upload_cfg_file").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#backbone_uplink_upload_cfg_file").html("");
                                    $("#backbone_uplink_cfg_attachment").val("");
                                    $("#backbone_uplink_cfg_file").val("");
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
        $(document).on('change', '#backbone_uplink_cfg_file_2', function() {
            var property = document.getElementById("backbone_uplink_cfg_file_2").files[0];
            var image_name = property.name;
            var image_extension = image_name.split('.').pop().toLowerCase();
            //var token = "<?php echo csrf_token(); ?>";

            if(jQuery.inArray(image_extension, ['txt']) == -1) {
                alert("Invalid file");
                $('#backbone_uplink_cfg_file_2').val("");
                return false;
            }
            var image_size = property.size;
            if(image_size > 1000000) {
                alert("File size is very big");
                $('#backbone_uplink_cfg_file_2').val("");
                return false;
            }
            else {
                var form_data = new FormData();
                form_data.append("file", property);
                form_data.append("_token", token);
                $.ajax({
                    _token: token,
                    url: backbone_uplink_cfg_upload,
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $("#backbone_uplink_upload_cfg_file_2").html("<label class='text-success'>File Uploading......</label>");
                    },
                    success: function(data) {
                        $("#backbone_uplink_upload_cfg_file_2").html(data.backbone_uplink_view_file);
                        $("#backbone_uplink_cfg_attachment_2").val(data.data_file_name);
                        // console.log(data);

                        // additional code

                        $("a.remove_bauplink_cfg_upload").on("click", function(e) {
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
                                    $("#backbone_uplink_upload_cfg_file_2").html("<label class='text-success'>File Removing......</label>");
                                },
                                success: function(data) {
                                    $("#backbone_uplink_upload_cfg_file_2").html("");
                                    $("#backbone_uplink_cfg_attachment_2").val("");
                                    $("#backbone_uplink_cfg_file_2").val("");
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
        $('#backbone_uplink_add_product').on( 'click', function(e){
            e.preventDefault();
            $(".backbone_uplink_product_price_new").clone(true).insertAfter("#backbone_uplink-my-id").attr('class', 'backbone_uplink_prodcut_price');
        });

        $("#backbone_uplink_remove_product").click(function(e) {
            e.preventDefault();
            $(".backbone_uplink_prodcut_price").last().remove();
        });
        // add remove option at fusion phase in data form for redundant
        $('#backbone_uplink_add_product_2').on( 'click', function(e){
            e.preventDefault();
            $(".backbone_uplink_product_price_new_2").clone(true).insertAfter("#backbone_uplink-my-id-2").attr('class', 'backbone_uplink_prodcut_price_2');
        });

        $("#backbone_uplink_remove_product_2").click(function(e) {
            e.preventDefault();
            $(".backbone_uplink_prodcut_price_2").last().remove();
        });
        // end add remove --------------------------------------------------------------------

        // function for when link type change
        $("#pri_backbone_uplink_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".backbone_uplink_pri_layer_1_fields").slideDown(700);
                $(".backbone_uplink_pri_field").slideUp(700);
            }
            else {
                $(".backbone_uplink_pri_layer_1_fields").slideUp(700);
                $(".backbone_uplink_pri_field").slideDown(700);
            }
        });
        $("#rdn_backbone_uplink_link_type").on("change", function() {
            var link_val = $(this).val();
            if(link_val == 'Layer 1') {
                $(".backbone_uplink_rdn_layer_1_fields").slideDown(700);
                $(".backbone_uplink_rdn_field").slideUp(700);
                
            }
            else {
                $(".backbone_uplink_rdn_layer_1_fields").slideUp(700);
                $(".backbone_uplink_rdn_field").slideDown(700);
            }
        });
		
        /****************** Primary Phase Data Submission ****************/
        $("#backbone_uplink-primary-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Submitted");

            // check ERT value
            /*if($("#backbone_uplink_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }*/

            // getting all form data
            var service_id = $("#service_type option:selected").attr("data-service");
            var backbone_uplink_date = $("#backbone_uplink_date").val();
            var backbone_uplink_client_name = $("#backbone_uplink_client_name").val();
            var backbone_uplink_area_code = $("#backbone_uplink_area_code").val();
            var backbone_uplink_service = $("#backbone_uplink_service").val();
            
            var backbone_uplink_ert = $("#backbone_uplink_ert").val();
            var backbone_uplink_address = $("#backbone_uplink_address").val();
            var backbone_uplink_imp_supervisor = $("#backbone_uplink_imp_supervisor").val();
            var backbone_uplink_design_supervisor = $("#backbone_uplink_design_supervisor").val();
            var backbone_uplink_assign = $("#backbone_uplink_assign").val();
            var backbone_uplink_contact_1 = $("#backbone_uplink_contact_1").val();
            var backbone_uplink_contact_2 = $("#backbone_uplink_contact_2").val();
            var backbone_uplink_contact_3 = $("#backbone_uplink_contact_3").val();
            var backbone_uplink_contact_4 = $("#backbone_uplink_contact_4").val();
            var backbone_uplink_contact_5 = $("#backbone_uplink_contact_5").val();
            var backbone_uplink_contact_6 = $("#backbone_uplink_contact_6").val();
            var backbone_uplink_phone_1 = $("#backbone_uplink_phone_1").val();
            var backbone_uplink_phone_2 = $("#backbone_uplink_phone_2").val();
            var backbone_uplink_phone_3 = $("#backbone_uplink_phone_3").val();
            var backbone_uplink_phone_4 = $("#backbone_uplink_phone_4").val();
            var backbone_uplink_phone_5 = $("#backbone_uplink_phone_5").val();
            var backbone_uplink_phone_6 = $("#backbone_uplink_phone_6").val();
            var backbone_uplink_email_1 = $("#backbone_uplink_email_1").val();
            var backbone_uplink_email_2 = $("#backbone_uplink_email_2").val();
            var backbone_uplink_email_3 = $("#backbone_uplink_email_3").val();
            var backbone_uplink_email_4 = $("#backbone_uplink_email_4").val();
            var backbone_uplink_email_5 = $("#backbone_uplink_email_5").val();
            var backbone_uplink_email_6 = $("#backbone_uplink_email_6").val();
            var backbone_uplink_stage_primary = $("input[type='checkbox'][name='backbone_uplink_stage_primary']:checked").val();
            backbone_uplink_stage_primary = (backbone_uplink_stage_primary) ? backbone_uplink_stage_primary : "-1";
            var backbone_uplink_primary_contact = $("input[type='radio'][name='backbone_uplink_primary_contact']:checked").val();
            backbone_uplink_primary_contact = (backbone_uplink_primary_contact) ? backbone_uplink_primary_contact : "-1";
            var district = $(".district").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: backbone_uplink_primary_phase,
                data: {
                    _token: token,
                    service_id: service_id,
                    backbone_uplink_date: backbone_uplink_date,
                    backbone_uplink_client_name: backbone_uplink_client_name,
                    backbone_uplink_area_code: backbone_uplink_area_code,
                    backbone_uplink_service: backbone_uplink_service,
                    
                    backbone_uplink_ert: backbone_uplink_ert,
                    backbone_uplink_address: backbone_uplink_address,
                    backbone_uplink_imp_supervisor: backbone_uplink_imp_supervisor,
                    backbone_uplink_design_supervisor: backbone_uplink_design_supervisor,
                    backbone_uplink_assign: backbone_uplink_assign,
                    backbone_uplink_contact_1: backbone_uplink_contact_1,
                    backbone_uplink_contact_2: backbone_uplink_contact_2,
                    backbone_uplink_contact_3: backbone_uplink_contact_3,
                    backbone_uplink_contact_4: backbone_uplink_contact_4,
                    backbone_uplink_contact_5: backbone_uplink_contact_5,
                    backbone_uplink_contact_6: backbone_uplink_contact_6,
                    backbone_uplink_phone_1: backbone_uplink_phone_1,
                    backbone_uplink_phone_2: backbone_uplink_phone_2,
                    backbone_uplink_phone_3: backbone_uplink_phone_3,
                    backbone_uplink_phone_4: backbone_uplink_phone_4,
                    backbone_uplink_phone_5: backbone_uplink_phone_5,
                    backbone_uplink_phone_6: backbone_uplink_phone_6,
                    backbone_uplink_email_1: backbone_uplink_email_1,
                    backbone_uplink_email_2: backbone_uplink_email_2,
                    backbone_uplink_email_3: backbone_uplink_email_3,
                    backbone_uplink_email_4: backbone_uplink_email_4,
                    backbone_uplink_email_5: backbone_uplink_email_5,
                    backbone_uplink_email_6: backbone_uplink_email_6,
                    backbone_uplink_stage_primary: backbone_uplink_stage_primary,
                    backbone_uplink_primary_contact: backbone_uplink_primary_contact,
                    district: district
                },
                success: function(data) {
                    console.log(data.last_insert_id);
                    $("#backbone_uplink_last_id").val(data.last_insert_id);
                    $("#backbone_uplink_service_data_id").val(data.service_data_id);

                    $(".modal-data").append("Backbone uplink data Inserted Successfully");
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_31").removeClass('in').addClass('collapse');
                        $("#collapse_3_32").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#backbone_uplink_btn_primary").prop("disabled", true);
                        $("#backbone_uplink_btn_design").prop("disabled", false);
                    });
                }
            });

        });


        /****************** Design Phase Data Submission ****************/
        $("#backbone_uplink-design-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Design Phase Submitted");

            var backbone_uplink_service_data_id = $("#backbone_uplink_service_data_id").val();
            var backbone_uplink_service_id = $("#service_type option:selected").attr("data-service");
            var backbone_uplink_attachment = $("#backbone_uplink_attachment").val();
            var backbone_uplink_pop_name = $("#backbone_uplink_pop_name").val();
            var backbone_uplink_device_name = $("#backbone_uplink_device_name").val();
            var backbone_uplink_pri_sw_port = $("#backbone_uplink_pri_sw_port").val();
            var backbone_uplink_pri_tx_rx_type = $("input[type='radio'][name='backbone_uplink_pri_tx_rx_type']:checked").val();
            var backbone_uplink_pri_fibar_plan = $("#backbone_uplink_pri_fibar_plan").val();
            var backbone_uplink_pri_existing_fiber = $("input[type='radio'][name='backbone_uplink_pri_existing_fiber']:checked").val();
            var backbone_uplink_pri_existing_fibar_details = $("#backbone_uplink_pri_existing_fibar_details").val();
            var backbone_uplink_pri_implement_as_design = $("input[type='radio'][name='backbone_uplink_pri_implement_as_design']:checked").val();
            var backbone_uplink_pri_design_etr = $("#backbone_uplink_pri_design_etr").val();
            var backbone_uplink_pri_design_assign = $("#backbone_uplink_pri_design_assign").val();
            var backbone_uplink_pri_design_remarks = $("#backbone_uplink_pri_design_remarks").val();

            var backbone_uplink_rdn_attachment = $("#backbone_uplink_rdn_attachment").val();
            var backbone_uplink_rdn_pop_name = $("#backbone_uplink_rdn_pop_name").val();
            var backbone_uplink_rdn_device_name = $("#backbone_uplink_rdn_device_name").val();
            var backbone_uplink_rdn_sw_port = $("#backbone_uplink_rdn_sw_port").val();
            var backbone_uplink_rdn_tx_rx_type = $("input[type='radio'][name='backbone_uplink_rdn_tx_rx_type']:checked").val();
            var backbone_uplink_rdn_fibar_plan = $("#backbone_uplink_rdn_fibar_plan").val();
            var backbone_uplink_rdn_existing_fiber = $("input[type='radio'][name='backbone_uplink_rdn_existing_fiber']:checked").val();
            var backbone_uplink_rdn_existing_fibar_details = $("#backbone_uplink_rdn_existing_fibar_details").val();
            var backbone_uplink_rdn_implement_as_design = $("input[type='radio'][name='backbone_uplink_rdn_implement_as_design']:checked").val();
            var backbone_uplink_rdn_design_etr = $("#backbone_uplink_rdn_design_etr").val();
            var backbone_uplink_rdn_design_assign = $("#backbone_uplink_rdn_design_assign").val();
            var backbone_uplink_rdn_design_remarks = $("#backbone_uplink_rdn_design_remarks").val();

            // sw ip
            var backbone_uplink_pri_sw_ip = $("#backbone_uplink_pop_name").find(':selected').attr('backbone_uplink-pri-ip');
            var backbone_uplink_rdn_sw_ip = $("#backbone_uplink_rdn_pop_name").find(':selected').attr('backbone_uplink-rdn-ip');

            var backbone_uplink_stage_design = $("input[type='checkbox'][name='backbone_uplink_stage_design']:checked").val();
            backbone_uplink_stage_design = (backbone_uplink_stage_design) ? backbone_uplink_stage_design : "-1";
            var customer_id = $("#backbone_uplink_last_id").val();

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: backbone_uplink_design_phase,
                data: {
                    _token: token,

                    backbone_uplink_pri_sw_ip: backbone_uplink_pri_sw_ip,
                    backbone_uplink_rdn_sw_ip: backbone_uplink_rdn_sw_ip,

                    service_data_id: backbone_uplink_service_data_id,
                    service_id: backbone_uplink_service_id,
                    backbone_uplink_pop_name: backbone_uplink_pop_name,
                    backbone_uplink_device_name: backbone_uplink_device_name,
                    backbone_uplink_pri_sw_port: backbone_uplink_pri_sw_port,
                    backbone_uplink_pri_tx_rx_type: backbone_uplink_pri_tx_rx_type,
                    backbone_uplink_pri_fibar_plan: backbone_uplink_pri_fibar_plan,
                    backbone_uplink_pri_existing_fiber: backbone_uplink_pri_existing_fiber,
                    backbone_uplink_pri_existing_fibar_details: backbone_uplink_pri_existing_fibar_details,
                    backbone_uplink_pri_implement_as_design: backbone_uplink_pri_implement_as_design,
                    backbone_uplink_pri_design_etr: backbone_uplink_pri_design_etr,
                    backbone_uplink_pri_design_assign: backbone_uplink_pri_design_assign,
                    backbone_uplink_pri_design_remarks: backbone_uplink_pri_design_remarks,

                    backbone_uplink_rdn_pop_name: backbone_uplink_rdn_pop_name,
                    backbone_uplink_rdn_device_name: backbone_uplink_rdn_device_name,
                    backbone_uplink_rdn_sw_port: backbone_uplink_rdn_sw_port,
                    backbone_uplink_rdn_tx_rx_type: backbone_uplink_rdn_tx_rx_type,
                    backbone_uplink_rdn_fibar_plan: backbone_uplink_rdn_fibar_plan,
                    backbone_uplink_rdn_existing_fiber: backbone_uplink_rdn_existing_fiber,
                    backbone_uplink_rdn_existing_fibar_details: backbone_uplink_rdn_existing_fibar_details,
                    backbone_uplink_rdn_implement_as_design: backbone_uplink_rdn_implement_as_design,
                    backbone_uplink_rdn_design_etr: backbone_uplink_rdn_design_etr,
                    backbone_uplink_rdn_design_assign: backbone_uplink_rdn_design_assign,
                    backbone_uplink_rdn_design_remarks: backbone_uplink_rdn_design_remarks,

                    customer_id: customer_id,
                    backbone_uplink_stage_design: backbone_uplink_stage_design,
                    attachment: backbone_uplink_attachment,
                    rdn_attachment: backbone_uplink_rdn_attachment
                },
                success: function(data) {
                    $(".modal-data").append(data);
                    $("#view-modal").modal();

                    $('#view-modal').on('hidden.bs.modal', function () {
                        $("#collapse_3_32").removeClass('in').addClass('collapse');
                        $("#collapse_3_33").removeClass('collapse').addClass('in');
                        // disable cur btn, enable next btn
                        $("#backbone_uplink_btn_design").prop("disabled", true);
                        $("#backbone_uplink_btn_link").prop("disabled", false);
                    });
                }
            });


        });


        /****************** Link Information Data Submission ****************/
        $("input[type='checkbox'][name='backbone_uplink_pri_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='backbone_uplink_pri_link_monitoring']:checked").val()) {
                $("#backbone_uplink-schedule-days").slideDown();
            }
            else {
                $("#backbone_uplink-schedule-days").slideUp();
            }
        });
        $("input[type='checkbox'][name='backbone_uplink_rdn_link_monitoring']").on("change", function() {
            if($("input[type='checkbox'][name='backbone_uplink_rdn_link_monitoring']:checked").val()) {
                $("#backbone_uplink-schedule-days-2").slideDown();
            }
            else {
                $("#backbone_uplink-schedule-days-2").slideUp();
            }
        });
        $("#backbone_uplink-link-phase").on('submit', function(e) {
            e.preventDefault();
            console.log("Form Fusion Phase Submitted");

            // check ERT value
            if($("#backbone_uplink_link_ert").val() == '') {
                $("div.modal-data").empty();
                $(".modal-data").append("ERT value can not be empty");
                $("#view-modal").modal();
                return false;
            }

            // getting all form data
            var backbone_uplink_service_data_id = $("#backbone_uplink_service_data_id").val();
            var service_id = $("#service_type option:selected").attr("data-service");
            var backbone_uplink_cfg_attachment = $("#backbone_uplink_cfg_attachment").val();
            var backbone_uplink_pri_ip = $("#backbone_uplink_pri_ip").val();
            var backbone_uplink_pri_sm = $("#backbone_uplink_pri_sm").val();
            var backbone_uplink_pri_gw = $("#backbone_uplink_pri_gw").val();
            var backbone_uplink_pri_valid_id = $("#backbone_uplink_pri_valid_id").val();
            var backbone_uplink_pri_bw = $("#backbone_uplink_pri_bw").val();
            var backbone_uplink_pri_routed_ip = $("#backbone_uplink_pri_routed_ip").val();
            var backbone_uplink_pri_cp_ip = $("#backbone_uplink_pri_cp_ip").val();
            var backbone_uplink_pri_radio_slave_ip = $("#backbone_uplink_pri_radio_slave_ip").val();
            var backbone_uplink_pri_radio_master_ip = $("#backbone_uplink_pri_radio_master_ip").val();
            var backbone_uplink_pri_host_group = $("#backbone_uplink_pri_host_group").val();
            var backbone_uplink_pri_monitoring_ip = $("#backbone_uplink_pri_monitoring_ip").val();
            var backbone_uplink_pri_link_work_assign = $("#backbone_uplink_pri_link_work_assign").val();
            var backbone_uplink_pri_link_imp_supervisor = $("#backbone_uplink_pri_link_imp_supervisor").val();
            var backbone_uplink_pri_link_work_ert = $("#backbone_uplink_pri_link_work_ert").val();
            var backbone_uplink_pri_link_tec_supervisor = $("#backbone_uplink_pri_link_tec_supervisor").val();
            var backbone_uplink_pri_link_remarks = $("#backbone_uplink_pri_link_remarks").val();
            var backbone_uplink_pri_ac_status = $("#backbone_uplink_pri_ac_status").val();
            var backbone_uplink_pri_signature_tec = $("#backbone_uplink_pri_signature_tec").val();
            var backbone_uplink_pri_signature_imp = $("#backbone_uplink_pri_signature_imp").val();
            var backbone_uplink_pri_link_work_assign_2 = $("#backbone_uplink_pri_link_work_assign_2").val();
            var backbone_uplink_pri_commissioning_date = $("#backbone_uplink_pri_commissioning_date").val();
            var backbone_uplink_pri_signature_design = $("#backbone_uplink_pri_signature_design").val();
            var backbone_uplink_pri_signature_unit_head = $("#backbone_uplink_pri_signature_unit_head").val();
            var backbone_uplink_pri_link_monitoring = $("input[type='checkbox'][name='backbone_uplink_pri_link_monitoring']:checked").val();
            backbone_uplink_pri_link_monitoring = (backbone_uplink_pri_link_monitoring) ? backbone_uplink_pri_link_monitoring : "-1";
            if(backbone_uplink_pri_link_monitoring != '-1') {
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

            var backbone_uplink_cfg_attachment_2 = $("#backbone_uplink_cfg_attachment_2").val();
            var backbone_uplink_rdn_ip = $("#backbone_uplink_rdn_ip").val();
            var backbone_uplink_rdn_sm = $("#backbone_uplink_rdn_sm").val();
            var backbone_uplink_rdn_gw = $("#backbone_uplink_rdn_gw").val();
            var backbone_uplink_rdn_valid_id = $("#backbone_uplink_rdn_valid_id").val();
            var backbone_uplink_rdn_bw = $("#backbone_uplink_rdn_bw").val();
            var backbone_uplink_rdn_routed_ip = $("#backbone_uplink_rdn_routed_ip").val();
            var backbone_uplink_rdn_cp_ip = $("#backbone_uplink_rdn_cp_ip").val();
            var backbone_uplink_rdn_radio_slave_ip = $("#backbone_uplink_rdn_radio_slave_ip").val();
            var backbone_uplink_rdn_radio_master_ip = $("#backbone_uplink_rdn_radio_master_ip").val();
            var backbone_uplink_rdn_host_group = $("#backbone_uplink_rdn_host_group").val();
            var backbone_uplink_rdn_monitoring_ip = $("#backbone_uplink_rdn_monitoring_ip").val();
            var backbone_uplink_rdn_link_work_assign = $("#backbone_uplink_rdn_link_work_assign").val();
            var backbone_uplink_rdn_link_imp_supervisor = $("#backbone_uplink_rdn_link_imp_supervisor").val();
            var backbone_uplink_rdn_link_work_ert = $("#backbone_uplink_rdn_link_work_ert").val();
            var backbone_uplink_rdn_link_tec_supervisor = $("#backbone_uplink_rdn_link_tec_supervisor").val();
            var backbone_uplink_rdn_link_remarks = $("#backbone_uplink_rdn_link_remarks").val();
            var backbone_uplink_rdn_ac_status = $("#backbone_uplink_rdn_ac_status").val();
            var backbone_uplink_rdn_signature_tec = $("#backbone_uplink_rdn_signature_tec").val();
            var backbone_uplink_rdn_signature_imp = $("#backbone_uplink_rdn_signature_imp").val();
            var backbone_uplink_rdn_link_work_assign_2 = $("#backbone_uplink_rdn_link_work_assign_2").val();
            var backbone_uplink_rdn_commissioning_date = $("#backbone_uplink_rdn_commissioning_date").val();
            var backbone_uplink_rdn_signature_design = $("#backbone_uplink_rdn_signature_design").val();
            var backbone_uplink_rdn_signature_unit_head = $("#backbone_uplink_rdn_signature_unit_head").val();
            var backbone_uplink_rdn_link_monitoring = $("input[type='checkbox'][name='backbone_uplink_rdn_link_monitoring']:checked").val();
            backbone_uplink_rdn_link_monitoring = (backbone_uplink_rdn_link_monitoring) ? backbone_uplink_rdn_link_monitoring : "-1";
            if(backbone_uplink_rdn_link_monitoring != '-1') {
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
            var pri_backbone_uplink_link_type = $("#pri_backbone_uplink_link_type").val();
            var rdn_backbone_uplink_link_type = $("#rdn_backbone_uplink_link_type").val();

            // new fields when layer_1 selected
            var backbone_uplink_pri_source_location = $("#backbone_uplink_pri_source_location").val();
            var backbone_uplink_pri_destination_location = $("#backbone_uplink_pri_destination_location").val();
            var backbone_uplink_pri_link_provider = $("#backbone_uplink_pri_link_provider").val();
            var backbone_uplink_rdn_source_location = $("#backbone_uplink_rdn_source_location").val();
            var backbone_uplink_rdn_destination_location = $("#backbone_uplink_rdn_destination_location").val();
            var backbone_uplink_rdn_link_provider = $("#backbone_uplink_rdn_link_provider").val();

            // bw type
            var backbone_uplink_pri_bw_type = $("#backbone_uplink_pri_bw_type").val();
            var backbone_uplink_rdn_bw_type = $("#backbone_uplink_rdn_bw_type").val();

            var customer_id = $("#backbone_uplink_last_id").val();
            var backbone_uplink_stage_link = $("input[type='checkbox'][name='backbone_uplink_stage_link']:checked").val();
            backbone_uplink_stage_link = (backbone_uplink_stage_link) ? backbone_uplink_stage_link : "-1";

            // ---------------------------------------------------------------------

            $("div.modal-data").empty();
            $.ajax({
                type: "POST",
                url: backbone_uplink_link_phase,
                data: {
                    _token: token,

                    pri_backbone_uplink_link_type: pri_backbone_uplink_link_type,
                    rdn_backbone_uplink_link_type: rdn_backbone_uplink_link_type,

                    backbone_uplink_pri_source_location: backbone_uplink_pri_source_location,
                    backbone_uplink_pri_destination_location: backbone_uplink_pri_destination_location,
                    backbone_uplink_pri_link_provider: backbone_uplink_pri_link_provider,
                    backbone_uplink_rdn_source_location: backbone_uplink_rdn_source_location,
                    backbone_uplink_rdn_destination_location: backbone_uplink_rdn_destination_location,
                    backbone_uplink_rdn_link_provider: backbone_uplink_rdn_link_provider,

                    backbone_uplink_pri_bw_type: backbone_uplink_pri_bw_type,
                    backbone_uplink_rdn_bw_type: backbone_uplink_rdn_bw_type,

                    service_data_id: backbone_uplink_service_data_id,
                    service_id: service_id,
                    customer_id: customer_id,
                    backbone_uplink_cfg_attachment: backbone_uplink_cfg_attachment,
                    backbone_uplink_pri_ip: backbone_uplink_pri_ip,
                    backbone_uplink_pri_sm: backbone_uplink_pri_sm,
                    backbone_uplink_pri_gw: backbone_uplink_pri_gw,
                    backbone_uplink_pri_valid_id: backbone_uplink_pri_valid_id,
                    backbone_uplink_pri_bw: backbone_uplink_pri_bw,
                    backbone_uplink_pri_routed_ip: backbone_uplink_pri_routed_ip,
                    backbone_uplink_pri_cp_ip: backbone_uplink_pri_cp_ip,
                    backbone_uplink_pri_radio_slave_ip: backbone_uplink_pri_radio_slave_ip,
                    backbone_uplink_pri_radio_master_ip: backbone_uplink_pri_radio_master_ip,
                    backbone_uplink_pri_host_group: backbone_uplink_pri_host_group,
                    backbone_uplink_pri_monitoring_ip: backbone_uplink_pri_monitoring_ip,
                    backbone_uplink_pri_link_work_assign: backbone_uplink_pri_link_work_assign,
                    backbone_uplink_pri_link_imp_supervisor: backbone_uplink_pri_link_imp_supervisor,
                    backbone_uplink_pri_link_work_ert: backbone_uplink_pri_link_work_ert,
                    backbone_uplink_pri_link_tec_supervisor: backbone_uplink_pri_link_tec_supervisor,
                    backbone_uplink_pri_link_remarks: backbone_uplink_pri_link_remarks,
                    backbone_uplink_pri_ac_status: backbone_uplink_pri_ac_status,
                    backbone_uplink_pri_signature_tec: backbone_uplink_pri_signature_tec,
                    backbone_uplink_pri_signature_imp: backbone_uplink_pri_signature_imp,
                    backbone_uplink_pri_link_work_assign_2: backbone_uplink_pri_link_work_assign_2,
                    backbone_uplink_pri_commissioning_date: backbone_uplink_pri_commissioning_date,
                    backbone_uplink_pri_signature_design: backbone_uplink_pri_signature_design,
                    backbone_uplink_pri_signature_unit_head: backbone_uplink_pri_signature_unit_head,
                    backbone_uplink_pri_link_monitoring: backbone_uplink_pri_link_monitoring,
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

                    backbone_uplink_cfg_attachment_2: backbone_uplink_cfg_attachment_2,
                    backbone_uplink_rdn_ip: backbone_uplink_rdn_ip,
                    backbone_uplink_rdn_sm: backbone_uplink_rdn_sm,
                    backbone_uplink_rdn_gw: backbone_uplink_rdn_gw,
                    backbone_uplink_rdn_valid_id: backbone_uplink_rdn_valid_id,
                    backbone_uplink_rdn_bw: backbone_uplink_rdn_bw,
                    backbone_uplink_rdn_routed_ip: backbone_uplink_rdn_routed_ip,
                    backbone_uplink_rdn_cp_ip: backbone_uplink_rdn_cp_ip,
                    backbone_uplink_rdn_radio_slave_ip: backbone_uplink_rdn_radio_slave_ip,
                    backbone_uplink_rdn_radio_master_ip: backbone_uplink_rdn_radio_master_ip,
                    backbone_uplink_rdn_host_group: backbone_uplink_rdn_host_group,
                    backbone_uplink_rdn_monitoring_ip: backbone_uplink_rdn_monitoring_ip,
                    backbone_uplink_rdn_link_work_assign: backbone_uplink_rdn_link_work_assign,
                    backbone_uplink_rdn_link_imp_supervisor: backbone_uplink_rdn_link_imp_supervisor,
                    backbone_uplink_rdn_link_work_ert: backbone_uplink_rdn_link_work_ert,
                    backbone_uplink_rdn_link_tec_supervisor: backbone_uplink_rdn_link_tec_supervisor,
                    backbone_uplink_rdn_link_remarks: backbone_uplink_rdn_link_remarks,
                    backbone_uplink_rdn_ac_status: backbone_uplink_rdn_ac_status,
                    backbone_uplink_rdn_signature_tec: backbone_uplink_rdn_signature_tec,
                    backbone_uplink_rdn_signature_imp: backbone_uplink_rdn_signature_imp,
                    backbone_uplink_rdn_link_work_assign_2: backbone_uplink_rdn_link_work_assign_2,
                    backbone_uplink_rdn_commissioning_date: backbone_uplink_rdn_commissioning_date,
                    backbone_uplink_rdn_signature_design: backbone_uplink_rdn_signature_design,
                    backbone_uplink_rdn_signature_unit_head: backbone_uplink_rdn_signature_unit_head,
                    backbone_uplink_rdn_link_monitoring: backbone_uplink_rdn_link_monitoring,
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
                    rdn_sch_fri_to: rdn_sch_fri_to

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