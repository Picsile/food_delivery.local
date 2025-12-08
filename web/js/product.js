$(() => {
   // Добавление товара в корзину
   $(".product-view").on("click", ".btn-add-item", function (e) {
      e.preventDefault();
      $.ajax({
         url: $(this).attr("href"),
         method: "POST",
         success: (data) => {
            if (data) {
               // Обновление корзины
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
            }
         },
      });
   });
});
