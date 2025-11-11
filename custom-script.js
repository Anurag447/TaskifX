$('#create').click(function(e){
    $('.body1').css('display', 'grid'); 
    let task=$('#task_name').val();
    if(task==null || task.trim()=== '' || task.length<3){
        $('.body1').show();
        setTimeout(function () {
            $('.body1').hide();
        }, 150);
        $('#msg').text('Please Enter a valid Task(min 3 characters)');
        return;
    }
    else{
        $('#msg').text('');
    }
   

    //Ajax Request to create task
    $.ajax({
        url:'task.php',
        type:'POST',
        data:{task_name:task},
        success:function(data){7
            let new_data;
            try {
                new_data=JSON.parse(data);
            } catch (error) {
                $('#msg').text('Invalid response from server');
                $('.body1').hide();
                return;
                
            }

            //task already exists
            if (new_data === true) {
                $('.body1').show();
                setTimeout(function () {
                    $('.body1').hide();
                }, 150);
                $('#msg').text('Task Already Exists');
                $('#task_name').val('');
                return;
            }

            
            // Case: Something went wrong
            if (new_data === false) {
                $('#msg').text('Something went wrong');
                $('.body1').hide();
                return;
            }

            // task creation
            if(new_data && new_data.task_name){
                var str=`
                <tr id="row_${count}"}>
                <td>${count}</td>
                <td>${new_data.task_name}</td>
                    <td><span class="badge bg-yellow">Pending</span></td>
                    <td>
                        <input type="checkbox" class="status-checkbox" data-task="${new_data.task_name}" data-row="${count}">
                        </td>
                
                </tr>`;
                $('#Taskcontainer').prepend(str);
                count++;
                $('.body1').css('display', 'none');

                Swal.fire({
                    title: "Successful!",
                    icon: "success",
                    draggable: true
                });

                $('#task_name').val('');
            }
            else{
                $('#msg').text('Invalid task data');
                $('.body1').hide();
            }
         
        }
    });
   
});


function changeStatus(value,row){
    $('.body1').css('display','grid');
    $.ajax({
        type: "POST",
        url: "update-task.php",
        data: {task_name:value},
        success: function (data) {
            if(data.trim()=='1'){
                Swal.fire({
                    title: "Success",
                    icon: "success",
                    text: "Task updated successfully",
                });
                $('#row_' + row).remove();
                $('.body1').css('display', 'none'); 
            }
            else{
                Swal.fire('Please try again');
                $('.body1').css('display', 'none');
            }
        }
    });
}
// for delegate error
$(document).on('change', '.status-checkbox', function () {
    let taskName = $(this).data('task');
    let rowIndex = $(this).data('row');
    changeStatus(taskName, rowIndex);
});


// Show All task
function ShowAllTask(){
    $('.body1').css('display', 'grid');
    
    $.ajax({
        type: "GET",
        url: "show-all-data.php",
        data:{},
        success: function (response) {
            $('#Taskcontainer').html(response);
            $('#switcher').text('Reset');
            $('#switcher').removeClass('btn-success').addClass('btn-danger');
            $('#switcher').attr('onclick','ResetTask()')
            $('.body1').css('display', 'none'); 
        },
        error: function() {
            $('.body1').css('display', 'none');
            Swal.fire('Error fetching tasks!');
        }
    });
}

function ResetTask() {
    $('.body1').css('display', 'grid'); // loader show

    $.ajax({
        url: 'show-pending-data.php',
        type: 'get',
        data: {},
        success: function(response) {
            $('#Taskcontainer').html(response);
            $('#switcher').text('Show All');
            $('#switcher').removeClass('btn-danger').addClass('btn-success');
            $('#switcher').attr('onclick','ShowAllTask()')
            $('.body1').css('display', 'none'); 
        },
        error: function() {
            $('.body1').css('display', 'none');
            Swal.fire('Error fetching tasks!');
        }
    });
}

// Delegate event handler for click event on element with id 'delete-btn'
$(document).on('click', '#delete-btn1', function() {
    var id = $(this).data('id');
    Swal.fire({
        title: "are u sure?",
        showDenyButton: false,
        showCancelButton: true,
        confirmButtonText: "Yes"
      }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'GET',
                url: 'delete.php',
                data: { id: id },
                success: function(data) {
                  if(data.trim() === '1'){
                      Swal.fire("Deleted!", "Your record has been deleted.", "success");
                    //   btn.closest('tr').remove();
                    $('#row_' + id).remove();            
                    }
                  else{
                      Swal.fire("Error!", "Something went wrong.", "error");
                  }
                }
              });
        } else if (result.isDenied) {
          Swal.fire("Changes are not saved", "", "info");
        }
      });
   
  });

$('#create-user').click(function(e){
    let name=$('#username').val();
    let id=$('#id').val();

    if(name==''){
        Swal.fire({
            icon: "error",
            title: "Don't leave Blank",
            text: "this field is mandatory"
          });
        $('#user_msg').text("Enter Valid Username");
        return;
    }
    $.ajax({
        type: "post",
        url: "username-handle.php",
        data: {username:name,id:id},
        success: function (response) {
            if(response=="1"){
                // console.log('hello');
                Swal.fire({
                    icon: "warning",
                    title: "this username not avaliable",
                    text: "Try Another"
                  });
                $('#user_msg').text("username not avaliable");
                return;
            }
            else if (response.trim() === "2") {
                $('#user_msg')
                    .removeClass('text-danger')
                    .addClass('text-success')
                    .text('Username updated successfully');
            
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
            }
             else {
                    $('#user_msg').text(response);
                    return;
                }
        }
    });
})


function GetProfile(user_id){
    $('#profile-modal').show();
    // let new_data;
  $.post("get-profile.php",{id:user_id},
    function (data, textStatus, jqXHR) {
       let new_data=JSON.parse(data);
        // console.log(new_data);
        $('#up_id').val(new_data.id);
        $('#up_name').val(new_data.name);
        $('#up_email').val(new_data.email);
    },
  );
}

function ShowUserTable(id){
    // console.log(count);
    // $('.body1').css('display', 'grid');
    
    $.ajax({
        type: "POST",
        url: "show-user-data.php",
        data:{id,id},
        success: function (response) {
            $('#Taskcontainer').html(response);
        },
        error: function() {
            $('.body1').css('display', 'none');
            Swal.fire('Error fetching tasks!');
        }
    });

}
