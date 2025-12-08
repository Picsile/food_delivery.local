$(() => {
   $(".btn-grade-like").on("click", function () {
      $(this).addClass("active");
      $(".btn-grade-dislike").removeClass("active");
      $("#comment-grade_id").val(1);
   });

   $(".btn-grade-dislike").on("click", function () {
      $(this).addClass("active");
      $(".btn-grade-like").removeClass("active");
      $("#comment-grade_id").val(2);
   });
});
