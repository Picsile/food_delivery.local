$(() => {
   $("#catalog-pjax").on("click", ".btn-accent", function (e) {
      e.preventDefault();
      $.ajax({
         url: $(this).attr("href"),
         method: "POST",
         success: (data) => {
            if (data) {
               $.ajax({
                  url: "/client/cart/get-count",
                  method: "POST",
                  success(value) {
                     if (value != 0) {
                        $("#cart-count").removeClass("d-none");
                        $("#cart-count").html(value);
                     } else {
                        $("#cart-count").addClass("d-none");
                     }
                  },
               });
               $.pjax.reload("#catalog-pjax");
            }
         },
      });
   });
});
