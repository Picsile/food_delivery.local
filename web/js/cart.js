$(() => {
   $("#cart-pjax").on("click", ".btn", function (e) {
      e.preventDefault();

      $.ajax({
         url: $(this).attr("href"),
         method: "POST",
         success: (data) => {
            if (data) {
               $.ajax({
                  url: "/client/cart/get-cart-data",
                  method: "POST",
                  success(cartData) {
                     console.log(1);
                     
                     if (cartData.amount > 0) {
                        $("#cart-count").removeClass("d-none");
                        $("#cart-count").html(cartData.amount);

                        $("#cart-items-count").removeClass("d-none");
                        $("#cart-items-count").html(cartData.amount + " товаров");

                        $("#btn-create-order").removeClass("disabled");
                     } else {
                        $("#cart-count").addClass("d-none");

                        $("#cart-items-count").addClass("d-none");
                        $("#btn-create-order").addClass("disabled");
                     }

                     $("#cart-sum").html(cartData.sum + 0 + " ₽");
                  },
               });

               $.pjax.reload("#cart-pjax");
            }
         },
      });
   });
});
