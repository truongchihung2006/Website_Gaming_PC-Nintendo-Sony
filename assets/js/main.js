<<<<<<< HEAD

document.addEventListener('DOMContentLoaded', function () {

    // Xác nhận trước khi thực hiện hành động xóa.
    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            const message = element.getAttribute('data-confirm')
                || 'Bạn có chắc chắn muốn thực hiện thao tác này?';

            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });


    // Thay đổi hình ảnh chính khi nhấn ảnh thu nhỏ.
    const mainImage = document.getElementById('mainProductImage');

    document.querySelectorAll('.thumbnail-item').forEach(function (item) {
        item.addEventListener('click', function () {
            const imageUrl = item.dataset.image;

            if (mainImage && imageUrl) {
                mainImage.src = imageUrl;
            }

            document.querySelectorAll('.thumbnail-item').forEach(function (thumb) {
                thumb.classList.remove('active');
            });

            item.classList.add('active');
        });
    });

    // Cập nhật giá và tồn kho khi chọn phiên bản.
    const variantSelect = document.getElementById('variant_id');
    const salePriceElement = document.getElementById('detailSalePrice');
    const originalPriceElement = document.getElementById('detailOriginalPrice');
    const stockElement = document.getElementById('stockInformation');
    const quantityInput = document.getElementById('quantity');
    const addCartButton = document.getElementById('addCartButton');

    if (variantSelect) {
        function updateVariantInformation() {
            const selectedOption = variantSelect.options[variantSelect.selectedIndex];

            if (!selectedOption) return;

            const price = Number(selectedOption.dataset.price || 0);
            const salePrice = Number(selectedOption.dataset.salePrice || price);
            const stock = Number(selectedOption.dataset.stock || 0);

            if (salePriceElement) {
                salePriceElement.textContent =
                    salePrice.toLocaleString('vi-VN') + ' đ';
            }

            if (originalPriceElement) {
                originalPriceElement.textContent =
                    price.toLocaleString('vi-VN') + ' đ';

                originalPriceElement.hidden = salePrice >= price;
            }

            if (stockElement) {
                stockElement.textContent = stock > 0
                    ? 'Còn ' + stock + ' sản phẩm'
                    : 'Tạm hết hàng';
            }

            if (quantityInput) {
                quantityInput.max = Math.max(1, stock);
                quantityInput.value = 1;
            }

            if (addCartButton) {
                addCartButton.disabled = stock <= 0;
            }
        }

        variantSelect.addEventListener('change', updateVariantInformation);
        updateVariantInformation();
    }

    // Không cho nhập số lượng lớn hơn tồn kho.
    if (quantityInput) {
        quantityInput.addEventListener('change', function () {
            const min = Number(quantityInput.min || 1);
            const max = Number(quantityInput.max || 99);
            let value = Number(quantityInput.value);

            if (!Number.isFinite(value)) {
                value = min;
            }

            quantityInput.value = Math.min(max, Math.max(min, value));
        });
    }


});

document.addEventListener('DOMContentLoaded', function () {

    // Kiểm tra các form có đánh dấu data-confirm
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const message = form.dataset.confirm;

            if (message && !confirm(message)) {
                event.preventDefault();
            }

        });

    });

    // Kiểm tra các trường số lượng không được âm
    document.querySelectorAll('input[type="number"][min="0"]').forEach(function (input) {

        input.addEventListener('change', function () {

            const min = Number(input.min);

            if (Number(input.value) < min) {
                input.value = min;
            }

        });

    });

    // Kiểm tra ngày bắt đầu và kết thúc trong form thống kê
    const startDate = document.querySelector('#date_start');
    const endDate = document.querySelector('#date_end');

    if (startDate && endDate) {

        startDate.addEventListener('change', function () {
            endDate.min = startDate.value;

            if (endDate.value && endDate.value < startDate.value) {
                endDate.value = startDate.value;
            }
        });

        endDate.addEventListener('change', function () {
            startDate.max = endDate.value;

            if (startDate.value && startDate.value > endDate.value) {
                startDate.value = endDate.value;
            }
        });

    }

=======

document.addEventListener('DOMContentLoaded', function () {

    // Xác nhận trước khi thực hiện hành động xóa.
    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            const message = element.getAttribute('data-confirm')
                || 'Bạn có chắc chắn muốn thực hiện thao tác này?';

            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });


    // Thay đổi hình ảnh chính khi nhấn ảnh thu nhỏ.
    const mainImage = document.getElementById('mainProductImage');

    document.querySelectorAll('.thumbnail-item').forEach(function (item) {
        item.addEventListener('click', function () {
            const imageUrl = item.dataset.image;

            if (mainImage && imageUrl) {
                mainImage.src = imageUrl;
            }

            document.querySelectorAll('.thumbnail-item').forEach(function (thumb) {
                thumb.classList.remove('active');
            });

            item.classList.add('active');
        });
    });

    // Cập nhật giá và tồn kho khi chọn phiên bản.
    const variantSelect = document.getElementById('variant_id');
    const salePriceElement = document.getElementById('detailSalePrice');
    const originalPriceElement = document.getElementById('detailOriginalPrice');
    const stockElement = document.getElementById('stockInformation');
    const quantityInput = document.getElementById('quantity');
    const addCartButton = document.getElementById('addCartButton');

    if (variantSelect) {
        function updateVariantInformation() {
            const selectedOption = variantSelect.options[variantSelect.selectedIndex];

            if (!selectedOption) return;

            const price = Number(selectedOption.dataset.price || 0);
            const salePrice = Number(selectedOption.dataset.salePrice || price);
            const stock = Number(selectedOption.dataset.stock || 0);

            if (salePriceElement) {
                salePriceElement.textContent =
                    salePrice.toLocaleString('vi-VN') + ' đ';
            }

            if (originalPriceElement) {
                originalPriceElement.textContent =
                    price.toLocaleString('vi-VN') + ' đ';

                originalPriceElement.hidden = salePrice >= price;
            }

            if (stockElement) {
                stockElement.textContent = stock > 0
                    ? 'Còn ' + stock + ' sản phẩm'
                    : 'Tạm hết hàng';
            }

            if (quantityInput) {
                quantityInput.max = Math.max(1, stock);
                quantityInput.value = 1;
            }

            if (addCartButton) {
                addCartButton.disabled = stock <= 0;
            }
        }

        variantSelect.addEventListener('change', updateVariantInformation);
        updateVariantInformation();
    }

    // Không cho nhập số lượng lớn hơn tồn kho.
    if (quantityInput) {
        quantityInput.addEventListener('change', function () {
            const min = Number(quantityInput.min || 1);
            const max = Number(quantityInput.max || 99);
            let value = Number(quantityInput.value);

            if (!Number.isFinite(value)) {
                value = min;
            }

            quantityInput.value = Math.min(max, Math.max(min, value));
        });
    }


});

document.addEventListener('DOMContentLoaded', function () {

    // Kiểm tra các form có đánh dấu data-confirm
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const message = form.dataset.confirm;

            if (message && !confirm(message)) {
                event.preventDefault();
            }

        });

    });

    // Kiểm tra các trường số lượng không được âm
    document.querySelectorAll('input[type="number"][min="0"]').forEach(function (input) {

        input.addEventListener('change', function () {

            const min = Number(input.min);

            if (Number(input.value) < min) {
                input.value = min;
            }

        });

    });

    // Kiểm tra ngày bắt đầu và kết thúc trong form thống kê
    const startDate = document.querySelector('#date_start');
    const endDate = document.querySelector('#date_end');

    if (startDate && endDate) {

        startDate.addEventListener('change', function () {
            endDate.min = startDate.value;

            if (endDate.value && endDate.value < startDate.value) {
                endDate.value = startDate.value;
            }
        });

        endDate.addEventListener('change', function () {
            startDate.max = endDate.value;

            if (startDate.value && startDate.value > endDate.value) {
                startDate.value = endDate.value;
            }
        });

    }

>>>>>>> 986578f046c54952d476a092820199acec53ab4e
});