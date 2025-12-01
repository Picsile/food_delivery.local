$(() => {
   $(".like").on("click", function () {
      $(this).addClass("active");
      $(".dislike").removeClass("active");
      $("#comment-grade_id").val(1);
   });

   $(".dislike").on("click", function () {
      $(this).addClass("active");
      $(".like").removeClass("active");
      $("#comment-grade_id").val(2);
   });
});
