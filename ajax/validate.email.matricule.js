//Fires when leaving an input.
$('#email').on('blur', function(){
    $.ajax({
        type:'GET',
        url:'includes/db.php',
        dataType:'json',
        data:{
            action:'emailExists',
            email: this.value,
        },
        success: function(response){
            console.log(response.data)
            var alertMsg = $('<div>').addClass('alert alert-danger').text("Email déja inscrits!")
            if (response.status === 'success' && response.data){
                $('#message').empty().append(alertMsg);
                return;
            }
        }    
    });
})

$('#matricule').on('blur', function(){
    $.ajax({
        type:'GET',
        url:'includes/db.php',
        dataTpe:'json',
        data:{
            action:'matriculeExists',
            matricule:this.value,
        },
        success: function(response){
            console.log(response.data);
            var alertMsg = $('<div>').addClass('alert alert-danger').text('Matricule éxistant !');
            if (response.status === 'success' && response.data){
                $('#message').empty().append(alertMsg);
                return;
            }
        }     
    });
});