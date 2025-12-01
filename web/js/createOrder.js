$(() => {
   $("#order-add_address").on("click", function () {
      if ($(this).prop("checked")) {
         $(".field-order-new_address").removeClass("disabled");
         $(".field-order-new_address").addClass("input-hidden-active");

         $("#order-address_id").prop("disabled", true);
         $("#order-address_id").val("");
      } else {
         $(".field-order-new_address").addClass("disabled");
         $(".field-order-new_address").removeClass("input-hidden-active");

         $("#order-address_id").prop("disabled", false);
      }
   });
});
