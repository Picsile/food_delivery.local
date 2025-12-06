$(() => {
   // Назначить курьера
   $("#orders-pjax").on("click", ".btn-appoint-courier", function (e) {
      e.preventDefault();
      const orderId = $(this).data('order-id');
      const courierId = $(`select[data-order-id="${orderId}"]`).val();
      console.log(orderId, courierId);

      $.ajax({
         url: 'appoint-courier',
         method: "POST",
         data: {
            'Delivery[order_id]': orderId,
            'Delivery[courier_id]': courierId,
         },
         success: (data) => {
            if (data) {
               $.pjax.reload("#orders-pjax");
            }
         },
      });
   });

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
