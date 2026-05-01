$(document).ready(function(){
    //alert('hello');
    load();

});

function load(){
        
    var x = 1;

    $("#usertable tbody").empty();
    $.ajax({
        type:'GET',
        url:'./viewusertable',
        data:{

        },
        dataType:'json',
        success:function(data){
            $.each(data, function(index, element){
                $("#usertable tbody").append("<tr>"
                    +"<td>"+ x +"</td>"
                    +"<td>"+ element.name +"</td>"
                    +"<td>"+ element.email +"</td>"
                    +"<td>"+ element.mobile +"</td>"
                    +"<td><button class=\"btn green\" type=\"button\" onclick=\"editview("+element.id+");\">Edit</button>"+
                    "&nbsp"+"<a class=\"btn btn-danger\" href=\"./deleteuser/"+element.id+"\">Delete</a>"

                    +"</td>"
                    +"</tr>");
                x++;
            });

        }
    });
}

function editview(id){
    //alert('hello');

    $.ajax({
        type:'GET',
        url:'./showuserdata',
        data:{
            id:id
        },
        dataType:'json',
        success:function(data){
            //alert(data.name);
           // $("#name").val(data.name);
            $.each(data,function(index,element){
                console.log(data);
                $("#id").val(element.id);
                $("#name").val(element.name);
                $("#mobile").val(element.mobile);
                $("#email").val(element.email);
                $("#designation").val(element.designation);
                $("#address").val(element.address);
                $("#description").val(element.description);
            });
        }
    });
}

function deleteuser(id){
    //alert('hello');

    $.ajax({
        type:'GET',
        url:'./showuserdata',
        data:{
            id:id
        },
        dataType:'json',
        success:function(data){
            //alert(data.name);
           // $("#name").val(data.name);
            $.each(data,function(index,element){
                console.log(data);
                
            });
        }
    });
}

function updateuser(){

    id = ("#id").val();
    name =  $("#name").val();
    mobile = $("#mobile").val();
    email =  $("#email").val();
    designation =  $("#designation").val();
    description = $("#description").val();
    token = $("#token").val();
    
    if(name==''||mobile==''||email==''||designation==''||description){
        alert('Field must not be empty');
    }else{
        $.ajax({
            type:'POST',
            url:'./updateuser',
            data:{
                id:id,
                name:name,
                mobile:mobile,
                email:email,
                designation:designation,
                description:description,
                _token:token

            },
            dataType:'text',
            success:function(data){
                alert(data);
                fclear();
            }
        });
    };
}

function fclear(){
    $("#id").val();
    $("#name").val();
    $("#mobile").val();
    $("#email").val();
    $("#designation").val();
    $("#description").val();
} 