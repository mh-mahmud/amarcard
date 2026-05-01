$(document).ready(function(){
	//alert('hello');
	$("#microsoft_info").on('submit', function(e) {
		e.preventDefault();
	   id = $("#mid").val();
	   mic_date = $("#mic_date").val();
	   mic_adviceno   = $("#mic_adviceno").val();
	   mic_clientname = $("#mic_clientname").val();
	   mic_areacode = $("#mic_areacode").val();
	   mic_servicetype = $("#mic_servicetype").val();
	   mic_linktype    =$("#mic_linktype").val();
	   mic_ert = $("#mic_ert").val();
	   mic_subclient = $("#mic_subclient").val();
	   mic_branch = $("#mic_branch").val();
	   mic_address = $("#mic_address").val();
	   mic_implsup = $("#mic_implsup").val();
	   mic_dessup = $("#mic_dessup").val();
	   mic_assign = $("#mic_assign").val();
	   mic_contactperson1 = $("#mic_contactperson1").val();
	   mic_phone1 = $("#mic_phone1").val();
	   mic_email1 = $("#mic_email1").val();
	   mic_contactperson2 = $("#mic_contactperson2").val();
	   mic_phone2 = $("#mic_phone2").val();
	   mic_email2 = $("#mic_email2").val();
	   mic_contactperson3 = $("#mic_contactperson3").val();
	   mic_phone3 = $("#mic_phone3").val();
	   mic_email3 = $("#mic_email3").val();
	   mic_contactperson4 = $("#mic_contactperson4").val();
	   mic_phone4 = $("#mic_phone4").val();
	   mic_email4 = $("#mic_email4").val();
	   mic_contactperson5 = $("#mic_contactperson5").val();
	   mic_phone5 = $("#mic_phone5").val();
	   mic_email5 = $("#mic_email5").val();
	   mic_contactperson6 = $("#mic_contactperson6").val();
	   mic_phone6 = $("#mic_phone6").val();
	   mic_email6 = $("#mic_email6").val();
	   mic_activedirectory = $("#mic_activedirectory").val();
	   mic_adreplication   = $("#mic_adreplication").val();
	   mic_clientdomainname = $("#mic_clientdomainname").val();
	   mic_email 			= $("#mic_email").val();
	   mic_msservices	    = $("#mic_msservices").val();
	   mic_serviceversion = $("#mic_serviceversion").val();
	   token = $("#token").val();

	   
	   $("div.modal-data").empty();
	   $.ajax({
	   		type:'POST',
	   		url:'./insert_microsoft',
	   		data:{
	   			_token:token,
	   			mic_date:mic_date,
	   			mic_adviceno:mic_adviceno,
	   			mic_clientname:mic_clientname,
	   			mic_areacode:mic_areacode,
	   			mic_servicetype:mic_servicetype,
	   			mic_linktype:mic_linktype,
	   			mic_ert:mic_ert,
	   			mic_subclient:mic_subclient,
	   			mic_branch:mic_branch,
	   			mic_address:mic_address,
	   			mic_implsup:mic_implsup,
	   			mic_dessup:mic_dessup,
	   			mic_assign:mic_assign,
	   			mic_contactperson1:mic_contactperson1,
	   			mic_contactperson2:mic_contactperson2,
	   			mic_contactperson3:mic_contactperson3,
	   			mic_contactperson4:mic_contactperson4,
	   			mic_contactperson5:mic_contactperson5,
	   			mic_contactperson6:mic_contactperson6,
	   			mic_phone1:mic_phone1,
	   			mic_phone2:mic_phone2,
	   			mic_phone3:mic_phone3,
	   			mic_phone4:mic_phone4,
	   			mic_phone5:mic_phone5,
	   			mic_phone6:mic_phone6,
	   			mic_email1:mic_email1,
	   			mic_email2:mic_email2,
	   			mic_email3:mic_email3,
	   			mic_email4:mic_email4,
	   			mic_email5:mic_email5,
	   			mic_email6:mic_email6,
	   			mic_activedirectory:mic_activedirectory,
	   			mic_adreplication:mic_adreplication,
	   			mic_clientdomainname:mic_clientdomainname,
	   			mic_email:mic_email,
	   			mic_msservices:mic_msservices,
	   			mic_serviceversion:mic_serviceversion
	   			
	   			
	   		},
	   		
	   		success: function(data){
	   			fromClear();
	   			alert(data);
	   			
	   		}

	   });
	});
	function fromClear(){
	   $("#mic_date").val('');
	   $("#mic_adviceno").val('');
	   $("#mic_clientname").val('');
	   $("#mic_areacode").val('');
	   $("#mic_servicetype").val('');
	   $("#mic_ert").val('');
	   $("#mic_branch").val('');
	   $("#mic_linktype").val('');
	   $("#mic_subclient").val('');
	   $("#mic_address").val('');
	   $("#mic_implsup").val('');
	   $("#mic_dessup").val('');
	   $("#mic_assign").val('');
	   $("#mic_contactperson1").val('');
	   $("#mic_phone1").val('');
	   $("#mic_email1").val('');
	   $("#mic_contactperson2").val('');
	   $("#mic_phone2").val('');
	   $("#mic_email2").val('');
	   $("#mic_contactperson3").val('');
	   $("#mic_phone3").val('');
	   $("#mic_email3").val('');
	   $("#mic_contactperson4").val('');
	   $("#mic_phone4").val('');
	   $("#mic_email4").val('');
	   $("#mic_contactperson5").val('');
	   $("#mic_phone5").val('');
	   $("#mic_email5").val('');
	   $("#mic_contactperson6").val('');
	   $("#mic_phone6").val('');
	   $("#mic_email6").val('');
	   $("#mic_activedirectory").val('');
	   $("#mic_adreplication").val('');
	   $("#mic_clientdomainname").val('');
	   $("#mic_email").val('');
	   $("#mic_msservices").val('');
	   $("#mic_serviceversion").val('');
	}

	
    

});