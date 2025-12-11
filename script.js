$(document).ready(function(){
  $("#regForm").on("submit", function(){
    alert("🎉 Your application is being submitted!");
  });

  $("input, textarea, select").focus(function(){
    $(this).css("background-color", "#f0f8ff");
  }).blur(function(){
    $(this).css("background-color", "#fff");
  });
});