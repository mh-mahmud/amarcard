$(document).ready(function(){
	//alert('hello');
	$("#barracuda_info").on('submit', function(e) {
		e.preventDefault();
	   id = $("#mid").val();
	   bar_date = $("#bar_date").val();
	   bar_adviceno   = $("#bar_adviceno").val();
	   bar_clientname = $("#bar_clientname").val();
	   bar_areacode = $("#bar_areacode").val();
	   bar_servicetype = $("#bar_servicetype").val();
	   bar_linktype    =$("#bar_linktype").val();
	   bar_ert = $("#bar_ert").val();
	   bar_subclient = $("#bar_subclient").val();
	   bar_branch = $("#bar_branch").val();
	   bar_address = $("#bar_address").val();
	   bar_implsup = $("#bar_implsup").val();
	   bar_dessup = $("#bar_dessup").val();
	   bar_assign = $("#bar_assign").val();
	   bar_contactperson1 = $("#bar_contactperson1").val();
	   bar_phone1 = $("#bar_phone1").val();
	   bar_email1 = $("#bar_email1").val();
	   bar_contactperson2 = $("#bar_contactperson2").val();
	   bar_phone2 = $("#bar_phone2").val();
	   bar_email2 = $("#bar_email2").val();
	   bar_contactperson3 = $("#bar_contactperson3").val();
	   bar_phone3 = $("#bar_phone3").val();
	   bar_email3 = $("#bar_email3").val();
	   bar_contactperson4 = $("#bar_contactperson4").val();
	   bar_phone4 = $("#bar_phone4").val();
	   bar_email4 = $("#bar_email4").val();
	   bar_contactperson5 = $("#bar_contactperson5").val();
	   bar_phone5 = $("#bar_phone5").val();
	   bar_email5 = $("#bar_email5").val();
	   bar_contactperson6 = $("#bar_contactperson6").val();
	   bar_phone6 = $("#bar_phone6").val();
	   bar_email6 = $("#bar_email6").val();
	   bar_inbound = $("#bar_inbound").val();
	   bar_outbound   = $("#bar_outbound").val();
	   bar_domainname = $("#bar_domainname").val();
	   bar_mailserver 	= $("#bar_mailserver").val();
	   bar_mailserverversion = $("#bar_mailserverversion").val();
	   bar_service = $("#bar_service").val();
	   bar_totlauser = $("#bar_totlauser").val();
	   token = $("#token").val();

	   
	   $("div.modal-data").empty();
	   $.ajax({
	   		type:'POST',
	   		url:'./insert_barracuda',
	   		data:{
	   			_token:token,
	   			bar_date:bar_date,
	   			bar_adviceno:bar_adviceno,
	   			bar_clientname:bar_clientname,
	   			bar_areacode:bar_areacode,
	   			bar_servicetype:bar_servicetype,
	   			bar_linktype:bar_linktype,
	   			bar_ert:bar_ert,
	   			bar_subclient:bar_subclient,
	   			bar_branch:bar_branch,
	   			bar_address:bar_address,
	   			bar_implsup:bar_implsup,
	   			bar_dessup:bar_dessup,
	   			bar_assign:bar_assign,
	   			bar_contactperson1:bar_contactperson1,
	   			bar_contactperson2:bar_contactperson2,
	   			bar_contactperson3:bar_contactperson3,
	   			bar_contactperson4:bar_contactperson4,
	   			bar_contactperson5:bar_contactperson5,
	   			bar_contactperson6:bar_contactperson6,
	   			bar_phone1:bar_phone1,
	   			bar_phone2:bar_phone2,
	   			bar_phone3:bar_phone3,
	   			bar_phone4:bar_phone4,
	   			bar_phone5:bar_phone5,
	   			bar_phone6:bar_phone6,
	   			bar_email1:bar_email1,
	   			bar_email2:bar_email2,
	   			bar_email3:bar_email3,
	   			bar_email4:bar_email4,
	   			bar_email5:bar_email5,
	   			bar_email6:bar_email6,
	   			bar_inbound:bar_inbound,
	   			bar_outbound:bar_outbound,
	   			bar_domainname:bar_domainname,
	   			bar_mailserver:bar_mailserver,
	   			bar_mailserverversion:bar_mailserverversion,
	   			bar_service:bar_service,
	   			bar_totlauser:bar_totlauser
	   			
	   			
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
	   $("#bar_date").val('');
	   $("#bar_adviceno").val('');
	   $("#bar_clientname").val('');
	   $("#bar_areacode").val('');
	   $("#bar_servicetype").val('');
	   $("#bar_ert").val('');
	   $("#bar_branch").val('');
	   $("#bar_linktype").val('');
	   $("#bar_subclient").val('');
	   $("#bar_address").val('');
	   $("#bar_implsup").val('');
	   $("#bar_dessup").val('');
	   $("#bar_assign").val('');
	   $("#bar_contactperson1").val('');
	   $("#bar_phone1").val('');
	   $("#bar_email1").val('');
	   $("#bar_contactperson2").val('');
	   $("#bar_phone2").val('');
	   $("#bar_email2").val('');
	   $("#bar_contactperson3").val('');
	   $("#bar_phone3").val('');
	   $("#bar_email3").val('');
	   $("#bar_contactperson4").val('');
	   $("#bar_phone4").val('');
	   $("#bar_email4").val('');
	   $("#bar_contactperson5").val('');
	   $("#bar_phone5").val('');
	   $("#bar_email5").val('');
	   $("#bar_contactperson6").val('');
	   $("#bar_phone6").val('');
	   $("#bar_email6").val('');
	   $("#bar_inbound").val('');
	   $("#bar_outbound").val('');
	   $("#bar_domainname").val('');
	   $("#bar_mailserver").val('');
	   $("#bar_mailserverversion").val('');
	   $("#bar_service").val('');
	   $("#bar_totlauser").val('');
	}


});