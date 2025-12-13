$(() => {
    const initRating = () => {
        const ratingSelects = document.querySelectorAll(".courier-rating-select");
        
        ratingSelects.forEach((select) => {
            if (select.classList.contains('rating-initialized')) return;
            
            if (typeof StarRating !== 'undefined') {
                new StarRating(select, {
                    clearable: false,
                    maxStars: 5,
                    tooltip: false
                });
                
                select.classList.add('rating-initialized');
            }
        });
    };

    initRating();

    $(document).on('pjax:end', function() {
        initRating();
    });

    $(document).on("change", ".courier-rating-select", function () {
        const $this = $(this);
        const orderId = $this.data("order-id");
        const userId = $this.data("user-id");
        const rating = $this.val();
        
        if (!rating) return;

        $.ajax({
            url: "rate-courier",
            method: "POST",
            data: {
                'Rating[order_id]': orderId,
                'Rating[user_id]': userId,
                'Rating[point]': rating,
                _csrf: yii.getCsrfToken(),
            },
            success: function (data) {
                if (data === true || data.success) {
                    const $wrapper = $this.closest('.rating-wrapper');
                    $wrapper.find('.rating-message').remove();
                    $wrapper.find('.rating-message-container').html('<div class="rating-message text-success mt-2">Спасибо за вашу оценку!</div>');
                    
                    // Обновляем текст сообщения через 2 секунды
                    setTimeout(() => {
                        $wrapper.find('.rating-message-container').html(`<div class="rating-message text-success mt-2">Вы оценили курьера на ${rating} звезд</div>`);
                    }, 2000);

                } else {
                    console.error('Ошибка сохранения рейтинга', data);
                }
            },
            error: function(xhr, status, error) {
                console.error('Ошибка отправки:', error);
            }
        });
    });
});
