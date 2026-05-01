$(document).ready(function(){
	//alert('hello');
	$("#vps_info").on('submit', function(e) {
		e.preventDefault();
	   id = $("#mid").val();
	   vps_date = $("#vps_date").val();
	   vps_adviceno   = $("#vps_adviceno").val();
	   vps_clientname = $("#vps_clientname").val();
	   vps_areacode = $("#vps_areacode").val();
	   vps_servicetype = $("#vps_servicetype").val();
	   vps_linktype    =$("#vps_linktype").val();
	   vps_ert = $("#vps_ert").val();
	   vps_subclient = $("#vps_subclient").val();
	   vps_branch = $("#vps_branch").val();
	   vps_address = $("#vps_address").val();
	   vps_implsup = $("#vps_implsup").val();
	   vps_dessup = $("#vps_dessup").val();
	   vps_assign = $("#vps_assign").val();
	   vps_contactperson1 = $("#vps_contactperson1").val();
	   vps_phone1 = $("#vps_phone1").val();
	   vps_email1 = $("#vps_email1").val();
	   vps_contactperson2 = $("#vps_contactperson2").val();
	   vps_phone2 = $("#vps_phone2").val();
	   vps_email2 = $("#vps_email2").val();
	   vps_contactperson3 = $("#vps_contactperson3").val();
	   vps_phone3 = $("#vps_phone3").val();
	   vps_email3 = $("#vps_email3").val();
	   vps_contactperson4 = $("#vps_contactperson4").val();
	   vps_phone4 = $("#vps_phone4").val();
	   vps_email4 = $("#vps_email4").val();
	   vps_contactperson5 = $("#vps_contactperson5").val();
	   vps_phone5 = $("#vps_phone5").val();
	   vps_email5 = $("#vps_email5").val();
	   vps_contactperson6 = $("#vps_contactperson6").val();
	   vps_phone6 = $("#vps_phone6").val();
	   vps_email6 = $("#vps_email6").val();
	   vps_ostype = $("#vps_ostype").val();
	   vps_osversion   = $("#vps_osversion").val();
	   vps_type = $("#vps_type").val();
	   vps_core 	= $("#vps_core").val();
	   vps_memory = $("#vps_memory").val();
	   vps_space = $("#vps_space").val();
	   vps_bandwith = $("#vps_bandwith").val();
	   vps_remoteaccess = $("#vps_remoteaccess").val();
	   token = $("#token").val();

	   
	   $("div.modal-data").empty();
	   $.ajax({
	   		type:'POST',
	   		url:'./insert_vps',
	   		data:{
	   			_token:token,
	   			vps_date:vps_date,
	   			vps_adviceno:vps_adviceno,
	   			vps_clientname:vps_clientname,
	   			vps_areacode:vps_areacode,
	   			vps_servicetype:vps_servicetype,
	   			vps_linktype:vps_linktype,
	   			vps_ert:vps_ert,
	   			vps_subclient:vps_subclient,
	   			vps_branch:vps_branch,
	   			vps_address:vps_address,
	   			vps_implsup:vps_implsup,
	   			vps_dessup:vps_dessup,
	   			vps_assign:vps_assign,
	   			vps_contactperson1:vps_contactperson1,
	   			vps_contactperson2:vps_contactperson2,
	   			vps_contactperson3:vps_contactperson3,
	   			vps_contactperson4:vps_contactperson4,
	   			vps_contactperson5:vps_contactperson5,
	   			vps_contactperson6:vps_contactperson6,
	   			vps_phone1:vps_phone1,
	   			vps_phone2:vps_phone2,
	   			vps_phone3:vps_phone3,
	   			vps_phone4:vps_phone4,
	   			vps_phone5:vps_phone5,
	   			vps_phone6:vps_phone6,
	   			vps_email1:vps_email1,
	   			vps_email2:vps_email2,
	   			vps_email3:vps_email3,
	   			vps_email4:vps_email4,
	   			vps_email5:vps_email5,
	   			vps_email6:vps_email6,
	   			vps_ostype:vps_ostype,
	   			vps_osversion:vps_osversion,
	   			vps_type:vps_type,
	   			vps_core:vps_core,
	   			vps_memory:vps_memory,
	   			vps_space:vps_space,
	   			vps_bandwith:vps_bandwith,
	   			vps_remoteaccess:vps_remoteaccess
	   			
	   			
	   		},
	   		
	   		success: function(data){
	   			fromClear();

	   			alert(data);
	   			/*$(".modal-data").append(data);
                $("#view-modal").modal();
                $('#view-modal').on('hidden.bs.modal', function () {
                });*/
	   			
	   		}

	   });
	});
	function fromClear(){
	   $("#vps_date").val('');
	   $("#vps_adviceno").val('');
	   $("#vps_clientname").val('');
	   $("#vps_areacode").val('');
	   $("#vps_servicetype").val('');
	   $("#vps_ert").val('');
	   $("#vps_branch").val('');
	   $("#vps_linktype").val('');
	   $("#vps_subclient").val('');
	   $("#vps_address").val('');
	   $("#vps_implsup").val('');
	   $("#vps_dessup").val('');
	   $("#vps_assign").val('');
	   $("#vps_contactperson1").val('');
	   $("#vps_phone1").val('');
	   $("#vps_email1").val('');
	   $("#vps_contactperson2").val('');
	   $("#vps_phone2").val('');
	   $("#vps_email2").val('');
	   $("#vps_contactperson3").val('');
	   $("#vps_phone3").val('');
	   $("#vps_email3").val('');
	   $("#vps_contactperson4").val('');
	   $("#vps_phone4").val('');
	   $("#vps_email4").val('');
	   $("#vps_contactperson5").val('');
	   $("#vps_phone5").val('');
	   $("#vps_email5").val('');
	   $("#vps_contactperson6").val('');
	   $("#vps_phone6").val('');
	   $("#vps_email6").val('');
	   $("#vps_ostype").val('');
	   $("#vps_osversion").val('');
	   $("#vps_type").val('');
	   $("#vps_core").val('');
	   $("#vps_memory").val('');
	   $("#vps_space").val('');
	   $("#vps_bandwith").val('');
	   $("#vps_remoteaccess").val('');
	}


});