$(() => {
   // Сменить статус
   $("#orders-pjax").on("click", ".btn-change-status", function (e) {
      e.preventDefault();

      const orderId = $(this).data("order-id");
      const alias = $(this).data("status-alias");
      console.log("changeStatus:", orderId, alias);

      $.ajax({
         url: "change-status",
         method: "POST",
         data: {
            id: orderId,
            alias: alias,
         },
         success(data) {
            if (data) {
               $.pjax.reload({ container: "#orders-pjax", timeout: 0 });
            }
         },
      });
   });
});
