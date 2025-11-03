function show() {
  $("#student").modal("show");
}

$("#submitStudent").click(function () {
  var name = $("#name").val();
  var email = $("#email").val();
  $.ajax({
    type: "post",
    url: "registerStudent.php",
    data: { name: name, email: email },
    success: function (response) {
      if (response == "true") {
        Swal.fire({
          title: "Registerd Successfully!",
          icon: "success",
          draggable: true,
        });
        $("#student").modal("hide");
        $("#name").val("");
        $("#email").val("");
      }
    },
  });
});

function addCourse() {
  $("#course").modal("show");
}

$("#addCourse").click(function () {
    var course = $("#course1").val();
    $.ajax({
      type: "post",
      url: "addCourse.php",
      data: { course:course },
      success: function (response) {
        if (response == "true") {
          Swal.fire({
            title: "Course Added Successfully!",
            icon: "success",
            draggable: true,
          });
          $("#course").modal("hide");
          $("#course1").val("");
        }
      },
    });
  });


function addMarks() {
  $("#mark").modal("show");
}

$('#mark1').click(function(){
    var id=$("#student_id").val();
    var course=$("#course_id").val();
    var score=$("#score").val();

    $.ajax({
        type: "post",
        url: "addMarks.php",
        data: { id:id,course:course,score:score },
        success: function (response) {
          if (response == "true") {
            Swal.fire({
              title: "Marks Added Successfully !",
              icon: "success",
              draggable: true,
            });
            $("#mark").modal("hide");
            $("#id").val("");
            $("#course").val("");
            $("#score").val("");
          }
        },
      });

    
});




$("#login").click(function () {
  var email = $("#login_email").val();
  var password = $("#login_password").val();
  $.ajax({
    type: "post",
    url: "login_handle.php",
    data: { email:email,password:password },
    success: function (response) {
      if (response == "true") {
        Swal.fire({
          title: "Login Successfully!",
          icon: "success",
          draggable: true,
        }).then(() => {
          window.location.href = 'index.php';
      });
        
      }
      else{
        Swal.fire({
          title: "Check your Credentail again!",
          icon: "error",
          draggable: true,
        })
      }
    },
  });
});
