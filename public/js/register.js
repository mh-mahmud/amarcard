$(document).ready(function(){
	//alert('hello');
    //$('#bulksms').text("NewText");
    $("#bulksms1").text('0');
    $("#maskingsms1").val('0');
    $("#pushpullsms1").val('0');
    $("#OBD1").val('0');
    $("#IVR1").val('0');
    $("#callcenter1").val('0');
    $("#total1").val('0');

    $("#bulksms").text('0.00');
    $("#maskingsms").text('0.00');
    $("#pushpullsms").text('0.00');
    $("#OBD").text('0.00');
    $("#IVR").text('0.00');
    $("#callcenter").text('0.00');
    $("#total").text('0.00');

	$('#checkbox1').click(function() {
		
        if ($('#checkbox1').is(':checked')) {
           
            var chk1 = 2000;
            $("#bulksms").text('2000.00');
            $("#checkbox1").val(1);
            $("#bulksms1").val(chk1);
            load();  

            $('#bulksms').css(
                "background-color","#E33B19"
                );          
        }
        else{
        	$("#bulksms").text(0);
            load();
            $('#bulksms').css(
                "background-color","#c2cad8"
            );
            $("#bulksms1").val(0);
        	 
        }
    });

    
    $('#checkbox2').click(function() {
		
        if ($('#checkbox2').is(':checked')) {
           
            var chk2 = 3000;
            $("#maskingsms").text('3000.00');
            $("#checkbox2").val(1);
            $("#maskingsms1").val(chk2);
            load();

            $('#maskingsms').css(
                "background-color","#E33B19"
            );
        }
        else{
        	$("#maskingsms").text(0);
             load();

            $('#maskingsms').css(
                "background-color","#c2cad8"
            );
            $("#maskingsms1").val(0);
        }
    });
    $('#checkbox3').click(function() {
		
        if ($('#checkbox3').is(':checked')) {
            
             $("#pushpullsms").text('2000.00');
             $("#checkbox3").val(1);
             $("#pushpullsms1").val(2000);
             load();

            $('#pushpullsms').css(
                "background-color","#E33B19"
            );
            
        }
        else{
        	$("#pushpullsms").text(0);
             load();

            $('#pushpullsms').css(
                "background-color","#c2cad8"
            );
            $("#pushpullsms1").val(0);
        }
    });
    $('#checkbox4').click(function() {
		
        if ($('#checkbox4').is(':checked')) {
            
             $("#OBD").text('2000.00');
             $("#checkbox4").val(1);
             $("#OBD1").val(2000);
             load();

            $('#OBD').css(
                "background-color","#E33B19"
            );
            $("#callcenter1").val(0);
        }
        else{
        	$("#OBD").text(0);
             load();

            $('#OBD').css(
                "background-color","#c2cad8"
            );
            $("#OBD1").val(0);
        }
    });
    $('#checkbox5').click(function() {
		
        if ($('#checkbox5').is(':checked')) {
           
             $("#IVR").text('2000.00');
             $("#checkbox5").val(1);
             $("#IVR1").val(2000);
             load();

             $('#IVR').css(
                "background-color","#E33B19"
                );
        }
        else{
        	$("#IVR").text(0);
             load();

            $('#IVR').css(
                "background-color","#c2cad8"
            );
            $("#IVR1").val(0); 
        }
    });
    $('#checkbox6').click(function() {
		 
        if ($('#checkbox6').is(':checked')) {
            
             $("#callcenter").text('2000.00');
             $("#checkbox6").val(1);
             $("#callcenter1").val(2000);
             load();

             $('#callcenter').css(
                "background-color","#E33B19"
                );
        }
        else{
        	$("#callcenter").text(0);
             load();

            $('#callcenter').css(
                "background-color","#c2cad8"
            );
            $("#callcenter1").val(0); 
        }
    });

});

function load(){
    var a=0;
    var b=0;
    var d=0;
    var e=0;
    var f=0;
    var g=0;
    var sum=0;
    if($('#checkbox1').is(':checked')) {
        a=parseInt($("#bulksms1").val());
        sum = a+b+d+e+f+g;
    }
    if($('#checkbox2').is(':checked')) {
        b=parseInt($("#maskingsms1").val());
        sum = a+b+d+e+f+g;
    }
    if($('#checkbox3').is(':checked')) {
        d=parseInt($("#pushpullsms1").val());
        sum = a+b+d+e+f+g;
    }
    if($('#checkbox4').is(':checked')) {
        e=parseInt($("#OBD1").val());
        sum = a+b+d+e+f+g;
    }
    if($('#checkbox6').is(':checked')) {
        f=parseInt($("#IVR1").val());
        sum = a+b+d+e+f+g;
    }
    if($('#checkbox6').is(':checked')) {
        g=parseInt($("#callcenter1").val());
        sum = a+b+d+e+f+g;
        
    }
    
    sum1 = parseFloat(sum).toFixed(2)
    //alert(sum);
    $("#total").text(sum1);
    $("#total1").val(sum);
} 