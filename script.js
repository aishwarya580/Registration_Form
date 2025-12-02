$(function(){
  // simple client-side validation
  $("#regForm").on("submit", function(e){
    $("#message").text("");
    var valid = true;
    // required fields
    $("#fname, #lname, #email").each(function(){
      if($.trim($(this).val()) === ""){
        $(this).addClass("error");
        valid = false;
      } else {
        $(this).removeClass("error");
      }
    });

    // email format check (basic)
    var email = $("#email").val().trim();
    if(email && !/^\S+@\S+\.\S+$/.test(email)){
      $("#email").addClass("error");
      $("#message").text("Please enter a valid email address.");
      valid = false;
    }

    if(!valid){
      e.preventDefault();
      $("#message").text("Please fix the highlighted fields.").addClass("error");
      return false;
    }

    // allow form to submit to PHP
    $("#submitBtn").prop("disabled", true).text("Submitting...");
  });

  $("#resetBtn").on("click", function(){
    $("#regForm")[0].reset();
    $("#message").text("");
    $("#submitBtn").prop("disabled", false).text("Submit");
    $("input,select,textarea").removeClass("error");
  });

  // Remove error class when user types
  $("input,textarea,select").on("input change", function(){ $(this).removeClass("error"); });
});