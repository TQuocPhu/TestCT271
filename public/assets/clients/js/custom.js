$(document).ready(function () {
    //**********************************
    // LOGIN, REGISTER
    // ********************************* */

    //validate register form
    $('#register-form').submit(function (e) {

        let name = $('input[name="name"]').val();
        let email = $('input[name="email"]').val();
        let password = $('input[name="password"]').val();
        let confirmPassword = $('input[name="confirmPassword"]').val();
        let checkbox1 = $('input[name="checkbox1"]').is(':checked');
        let checkbox2 = $('input[name="checkbox2"]').is(':checked');

        let errorMessage = '';

        if (name.length < 3) {
            errorMessage += 'Họ và tên phải có ít nhất 3 ký tự.<br>';
        }

        let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/

        if (!emailRegex.test(email)) {
            errorMessage += 'Email không hợp lệ.<br>';
        }

        if (password.length < 6) {
            errorMessage += 'Mật khẩu phải có ít nhất 6 ký tự.<br>';
        }

        if (password != confirmPassword) {
            errorMessage += 'Mật khẩu xác nhận không khớp.<br>';
        }

        if (!checkbox1 || !checkbox2) {
            errorMessage +=
                'Bạn phải đồng ý với điều khoản sử dụng và chính sách bảo mật.<br>';
        }

        if (errorMessage != '') {
            toastr.error(errorMessage, 'Lỗi đăng ký');
            e.preventDefault();
        }
    })

    //validate login form
    $('#login-form').submit(function (e) {

        toastr.clear();

        let email = $('input[name="email"]').val();
        let password = $('input[name="password"]').val();
        let errorMessage = '';

        let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/

        if (!emailRegex.test(email)) {
            errorMessage += 'Email không hợp lệ.<br>';
        }

        if (password.length < 6) {
            errorMessage += 'Mật khẩu phải có ít nhất 6 ký tự.<br>';
        }

        if (errorMessage != '') {
            toastr.error(errorMessage, 'Lỗi đăng nhập');
            e.preventDefault();
        }
    })

    // reset password
    $('#reset-password-form').submit(function (e) {

        toastr.clear();

        let email = $('input[name="email"]').val();
        let password = $('input[name="password"]').val();
        let confirmPassword = $('input[name="password_confirmation"]').val();
        let errorMessage = '';

        let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/

        if (!emailRegex.test(email)) {
            errorMessage += 'Email không hợp lệ.<br>';
        }

        if (password.length < 6) {
            errorMessage += 'Mật khẩu phải có ít nhất 6 ký tự.<br>';
        }

        if (password != confirmPassword) {
            errorMessage += 'Mật khẩu xác nhận không khớp.<br>';
        }

        if (errorMessage != '') {
            toastr.error(errorMessage, 'Lỗi đặt lại mật khẩu');
            e.preventDefault();
        }
    })



    //**********************************
    // UPDATE ACCOUNT INFO
    // ********************************* */
    //clicking on avt => open input file
    $('.profile-pic').click(function () {
        $('#avatar').click()
    })

    // select file img => display review img
    $('#avatar').change(function () {
        let input = this
        if (input.files && input.files[0]) {
            let reader = new FileReader()
            reader.onload = function (e) {
                $('#preview-image').attr('src', e.target.result) //base64 Data URL
            }
            reader.readAsDataURL(input.files[0])
        }
    })

    $('#update-account').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this)
        let urlUpdate = $(this).attr('action');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })

        $.ajax({
            url: urlUpdate,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $('.btn-wrapper button').text("Đang cập nhật...").attr('disabled', true)
            },
            success: function (res) {
                if (res.success) {
                    toastr.success(res.message);
                    // update new img 
                    if (res.avatar) {
                        $('#preview-image').attr('src', res.avatar);
                    } else {
                        toastr.error(res.message);
                    }
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors
                $.each(errors, function (key, value) {
                    toastr.error(value[0])
                })

            },
            complete: function () {
                $('.btn-wrapper button').text('Cập nhật').attr('disabled', false)
            }
        })
    })

    // change password
    $('#change-password-form').submit(function (e) {
        e.preventDefault();

        let currentPassword = $('input[name="current_password"]').val().trim();
        let newPassword = $('input[name="new_password"]').val().trim();
        let newConfirmPassword = $('input[name="confirm_new_password"]').val();
        let errorMessage = '';

        if (currentPassword.length < 6) {
            errorMessage += 'Mật khẩu hiện tại phải có ít nhất 6 ký tự.<br>';
        }

        if (newPassword.length < 6) {
            errorMessage += 'Mật khẩu mới phải có ít nhất 6 ký tự.<br>';
        }

        if (newPassword != newConfirmPassword) {
            errorMessage += 'Mật khẩu mới xác nhận không khớp.<br>';
        }

        if (errorMessage != '') {
            toastr.error(errorMessage, 'Lỗi thay đổi mật khẩu');
            return;
        }

        let formData = $(this).serialize(); //lấy tất cả trong form
        let urlUpdate = $(this).attr('action');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        $.ajax({
            url: urlUpdate,
            type: 'POST',
            data: formData,
            beforeSend: function () {
                $('.btn-wrapper button').text("Đang cập nhật...").attr('disabled', true)
            },
            success: function (res) {
                if (res.success) {
                    toastr.success(res.message);
                    $('#change-password-form')[0].reset();
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors
                $.each(errors, function (key, value) {
                    toastr.error(value[0])
                })
            },
            complete: function () {
                $('.btn-wrapper button').text('Cập nhật').attr('disabled', false)
            }
        })
    });

    //add address validation
    // $('#addAddressForm').submit(function(e){
    //     e.preventDefault();

    //     let isValid = true;

    //     //xóa tất cả thông báo lỗi cũ
    //     $('.error-message').remove();

    //     let full_name = $('#full_name').val().trim();
    //     let phone = $('#phone').val().trim();
    //     let address = $('#address').val().trim();
    //     let city = $('#city').val().trim();

    //     if(full_name.length < 3){
    //         isValid = false;
    //         $('#full_name').after(
    //             '<p class="error-message text-danger">Họ và tên không nhỏ hơn 3 kí tự.</p>'
    //         )
    //     }

    //     let phoneRegex = /^[0-9]{10,11}$/;
    //     if(!phoneRegex.test(phone)){
    //         isValid = false;
    //         $('#phone').after(
    //             '<p class="error-message text-danger">Số điện thoại không hợp lệ.</p>'
    //         )
    //     }

    //     if(isValid){
    //         // this.submit();
    //         $('#addAddressForm')[0].submit();
    //     }
    // });

    //add address validation (blur)
    // *****************************
    // Hàm hiển thị lỗi
    function showError(input, message) {
        // xóa lỗi cũ
        $(input).next('.error-message').remove();

        if (message) {
            $(input).after('<p class="error-message text-danger">' + message + '</p>');
        }
    }

    // Validate khi blur
    $('#full_name').blur(function () {
        let full_name = $('#full_name').val().trim();
        if (full_name.length < 3) {
            showError(this, 'Họ và tên không nhỏ hơn 3 kí tự.');
        } else {
            showError(this, '');
        }
    });

    $('#phone').blur(function () {
        let phone = $('#phone').val().trim();
        let phoneRegex = /^[0-9]{10,11}$/;
        if (!phoneRegex.test(phone)) {
            showError(this, 'Số điện thoại không hợp lệ.');
        } else {
            showError(this, '');
        }
    });

    $('#address').blur(function () {
        let address = $(this).val().trim();
        if (address.length < 5) {
            showError(this, 'Địa chỉ phải có ít nhất 5 kí tự.');
        } else {
            showError(this, '');
        }
    });

    $('#city').blur(function () {
        let city = $(this).val().trim();
        if (city.length < 2) {
            showError(this, 'Vui lòng nhập tên thành phố hợp lệ.');
        } else {
            showError(this, '');
        }
    });

    // Validate khi submit lần cuối
    $('#addAddressForm').submit(function (e) {
        e.preventDefault();
        let isValid = true;

        // Trigger lại validate của từng input
        $('#full_name, #phone, #address, #city').blur();

        // Nếu còn lỗi nào thì không submit
        if ($('.error-message:visible').length > 0) {
            isValid = false;
        }

        if (isValid) {
            $('#addAddressForm')[0].submit();
        }
    });


    //******************************
    //trang sản phẩm
    // *****************************

    // phân trang
    let currentPage = 1;
    $(document).on('click', '.pagination-link', function (e) {
        e.preventDefault();

        let pageUrl = $(this).attr('href');
        let page = pageUrl.split('page=')[1];
        currentPage = page;
        fetchProducts();
    })

    //Product hàm kết hợp lọc giữa filter, pagination


    function fetchProducts() {
        let category_id = $(".category-filter.active").data('id') || '';
        let minPrice = $(".slider-range").slider('values', 0);
        let maxPrice = $(".slider-range").slider('values', 1);
        let sort_by = $("#sort-by").val();

        let urlUpdate = 'products/filter';
        let urlPaginationFilter = 'products/filter?page=' + currentPage;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        $.ajax({
            url: urlPaginationFilter,
            type: 'GET',
            data: {
                category_id: category_id,
                min_price: minPrice,
                max_price: maxPrice,
                sort_by: sort_by
            },

            beforeSend: function () {
                $('#loader').show();
                $('#liton_product_grid').hide();
            },
            success: function (res) {
                $('#liton_product_grid').html(res.products);
                $('.ltn__pagination').html(res.pagination);
            },

            complete: function () {
                $('#loader').hide();
                $('#liton_product_grid').show();
            },

            error: function (xhr) {
                // let errors = xhr.responseJSON.errors
                // $.each(errors, function (key, value) {
                //     toastr.error(value[0])
                // })
                alert('Error filter ajax fetchProducts');
            },
        })
    }

    $(".category-filter").click(function () {
        $(".category-filter").removeClass('active');
        $(this).addClass('active');
        let currentPage = 1;
        fetchProducts();
    })

    $("#sort-by").change(function () {
        let currentPage = 1;
        fetchProducts();
    })


    //custom khoảng giá
    $(".slider-range").slider({
        range: true,
        min: 0,
        max: 300000,
        values: [0, 300000],
        slide: function (event, ui) {
            $(".amount").val(ui.values[0] + " - " + ui.values[1] + " VND");
        },
        change: function (event, ui) {
            let currentPage = 1;
            fetchProducts();
        }
    });
    $(".amount").val($(".slider-range").slider("values", 0) +
        " - " + $(".slider-range").slider("values", 1) + " VND");

    // ********************
    // detail product
    //********************* */

    //chỉnh tăng giảm số lượng
    if (window.location.pathname != '/cart') {
        $(document).on('click', '.qtybutton', function () {
            var $button = $(this);
            var $input = $button.siblings('input'); // lấy input cùng cấp button trên 
            var oldValue = parseInt($input.val());
            var maxStock = parseInt($input.data('max'));

            if ($button.hasClass('inc')) {
                if (oldValue < maxStock) {
                    $input.val(oldValue + 1);
                }
            } else if ($button.hasClass('dec')) {
                if (oldValue > 1) {
                    $input.val(oldValue - 1);
                }
            }
        });
    } else {
        $(document).on('click', '.qtybutton', function () {
            let $button = $(this);
            let $input = $button.siblings('input'); // lấy input cùng cấp button trên 
            let oldValue = parseInt($input.val());
            let maxStock = parseInt($input.data('max'));
            let productId = $input.data('id');
            let newValue = oldValue;

            if ($button.hasClass('inc') && oldValue < maxStock) {
                newValue = oldValue + 1;
            } else if ($button.hasClass('dec') && oldValue > 1) {
                newValue = oldValue - 1;
            }

            if (newValue != oldValue) {
                updateCart(productId, newValue, $input);
            }
        });
    }

    // ********************
    // Carts
    //********************* */

    //add-to-cart
    $(document).on('click', '.add-to-cart-btn', function (e) {
        e.preventDefault();
        let productId = $(this).data('id');
        let quantity = $(this)          //phần tử chứa lớp .add-to-cart-btn (thẻ a)
            .closest('li')      // thẻ li bao quanh phần tử a
            .prev()             // tìm thẻ li ngay trước thẻ li bao quanh thẻ a
            .find('.cart-plus-minus-box')  //tìm đến phần tử có class cart-plus-minus-box (thẻ input)
            .val();             // lấy giá trị bên trong thẻ input

        quantity = quantity ? quantity : 1;

        let urlAddToCart = '/cart/add';

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        $.ajax({
            url: urlAddToCart,
            type: 'POST',
            data: {
                product_id: productId,
                quantity: quantity,
            },

            success: function (res) {
                if (res.success) {
                    $('#add_to_cart_modal_' + productId).modal('show');
                    $('#quick_view_modal_' + productId).modal('hide');
                    $('#cart_count').text(res.cart_count)
                }
            },

            error: function (xhr) {
                alert('Error filter ajax addToCart in detail');
            },
        })
    });

    // ********************
    // Mini Cart
    //********************* */
    //mini-cart
    $('.mini-cart-icon').on('click', function (e) {
        $.ajax({
            url: '/mini-cart',
            type: 'GET',
            success: function (res) {
                if (res.status) {
                    $('#ltn__utilize-cart-menu .ltn__utilize-menu-inner').html(res.html);
                    $('#ltn__utilize-cart-menu').addClass('ltn__utilize-open');
                } else {
                    toastr.error('Không thể tải giỏ hàng');
                }
            }
        });
    });



    //remove product from mini cart
    $(document).on('click', '.mini-cart-item-delete', function (e) {
        let productId = $(this).data('id');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        $.ajax({
            url: '/cart/remove',
            type: 'POST',
            data: {
                product_id: productId,
            },

            success: function (res) {
                if (res.status) {
                    $('#cart_count').text(res.cart_count);
                    $('.mini-cart-icon').click();
                }
            },

            error: function (xhr) {
                alert('Error filter ajax removeFromMiniCart');
            },
        })
    });

    $(document).on('click', '.ltn__utilize-close', function (e) {
        $('#ltn__utilize-cart-menu').removeClass('ltn__utilize-open');
        $('.ltn__utilize-overlay').hide();
    });

    // ********************
    // Page Cart
    //********************* */
    //update quantity
    function updateCart(productId, quantity, $input) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        $.ajax({
            url: '/cart/update',
            type: 'POST',
            data: {
                product_id: productId,
                quantity: quantity,
            },

            success: function (res) {
                $input.val(res.quantity);
                $input.closest('tr').find('.cart-product-subtotal').text(res.subTotal + 'VND');
                $('.cart-total').text(res.total + 'VND');
                $('.cart-grand-total').text(res.grandTotal + 'VND');
            },

            error: function (xhr) {
                alert(xhr.responseJSON.error);
            },
        })
    }

    //remove cart trong trang giỏ hàng
    $('.remove-from-cart').on('click', function (e) {
        let productId = $(this).data('id');
        let row = $(this).closest('tr');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        });

        $.ajax({
            url: '/cart/remove-cart',
            type: 'POST',
            data: {
                product_id: productId,
            },

            success: function (res) {
                row.remove();
                $('.cart-total').text(res.total + 'VND');
                $('.cart-grand-total').text(res.grandTotal + 'VND');
                if ($('.cart-product-remove').length == 0) {
                    location.reload();
                }
            },

            error: function (xhr) {
                alert(xhr.responseJSON.error);
            },
        })
    });

    // ********************
    // Page Checkout
    //********************* */
    //thay đổi địa chỉ
    $('#list_address').change(function () {
        let addressId = $(this).val();

        $.ajax({
            url: '/checkout/get-address',
            type: 'GET',
            data: {
                address_id: addressId,
            },

            success: function (res) {
                if (res.success) {
                    $('input[name="ltn__name"]').val(res.data.full_name);
                    $('input[name="ltn__phone"]').val(res.data.phone);
                    $('input[name="ltn__address"]').val(res.data.address);
                    $('input[name="ltn__city"]').val(res.data.city);
                    $('input[name="address_id"]').val(res.data.id);
                }
            },

            error: function (xhr) {
                alert(xhr.responseJSON.error);
            },
        })
    })

    //Paypal
    function togglePayment() {
        if ($('#payment_paypal').is(':checked')) {
            $('#paypal-button-container').show();
            $('#order_button_cash').hide();
        } else {
            $('#paypal-button-container').hide();
            $('#order_button_cash').show();
        }
    }
    togglePayment();

    $('input[name="payment_method"]').on('change', togglePayment);

    var totalPriceText = $('.total-price-checkout').text().trim();
    var totalPriceNumber = parseFloat(totalPriceText.replace(/\./g, "").replace(" d", ""));

    paypal.Buttons({
        createOrder: function (data, actions) {
            return actions.order.create({
                purchase_units: [
                    {
                        amount: {
                            value: (totalPriceNumber / 25000).toFixed(2),
                        }
                    }
                ]
            })
        },
        onApprove: function (data, actions) {
            return actions.order.capture().then(function (details) {
                //gửi thông tin thanh toán lên server
                fetch("/checkout/paypal", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                    },
                    body: JSON.stringify({
                        orderID: data.orderID,
                        payerID: data.payerID,
                        transactionID: details.id,
                        amount: details.purchase_units[0].amount.value,
                        address_id: $("#list_address").val(),
                    }),
                })
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.success) {
                            toastr.success("Thanh toán thành công");
                            window.location.href = "/account";
                        } else {
                            alert("Có lỗi xảy ra, vui lòng thử lại");
                        }
                    })
            })
        }
    }).render('#paypal-button-container');

    // ********************
    // Rating Product
    //********************* */

    if (window.location.pathname.startsWith('/product')) {
        let selectedRating = 0;

        //hover star
        $('.rating-star').hover(function (e) {
            let value = $(this).data('value');
            highlightStars(value);
        }, function (e) {
            highlightStars(selectedRating);
        });

        //highlight star
        function highlightStars(rating) {
            $('.rating-star i').each(function () {
                let starValue = $(this).parent().data('value');
                if (starValue <= rating) {
                    $(this).removeClass('far').addClass('fas');
                } else {
                    $(this).removeClass('fas').addClass('far');
                }
            })
        }

        $('.rating-star').click(function (e) {
            e.preventDefault();
            selectedRating = $(this).data('value');
            $('#rating-value').val(selectedRating);
            highlightStars(selectedRating);
        });

        //submit rating with ajax
        $('#review-form').submit(function (e) {
            e.preventDefault();

            let productId = $(this).data('product-id');
            let rating = $('#rating-value').val();
            let content = $('#review-content').val();

            if (rating == 0) {
                $('review-content').html(
                    '<div class="alert alert-danger">Vui lòng chọn số sao đánh giá</div>'
                );
                return;
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                }
            });

            $.ajax({
                url: '/review',
                type: 'POST',
                data: {
                    product_id: productId,
                    rating: rating,
                    comment: content,
                },

                success: function (res) {
                    $('#review-content').val('');
                    selectedRating = 0;
                    highlightStars(0);
                    $('.ltn__comment-reply-area').hide();
                    toastr.success(res.message);

                    loadReviews(productId);
                },

                error: function (xhr) {
                    alert(xhr.responseJSON.error);
                },
            })
        })

        function loadReviews(productId) {
            $.ajax({
                url: "/review/" + productId,
                type: 'GET',

                success: function (res) {
                    $('.ltn__comment-inner').html(res);
                },
            })
        }
    }

    // ********************
    // Contact Page
    //********************* */

    $('#contact-form').on('submit', function (e) {
        // e.preventDefault();
        let name = $('input[name="name"]').val();
        let phone = $('input[name="phone"]').val();
        let email = $('input[name="email"]').val();
        let message = $('textarea[name="message"]').val();
        let errorMessage = '';

        if (name.length < 3) {
            errorMessage += 'Họ và tên phải có ít nhất 3 ký tự.<br>';
        }

        let phoneRegex = /^[0-9]{10,11}$/;
        if (!phoneRegex.test(phone)) {
            errorMessage += 'Số điện thoại không hợp lệ.<br>';
        }

        let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/
        if (!emailRegex.test(email)) {
            errorMessage += 'Email không hợp lệ.<br>';
        }

        if (message.length < 10) {
            errorMessage += 'Nội dung tin nhắn phải có ít nhất 10 ký tự.<br>';
        }

        if (errorMessage != '') {
            toastr.error(errorMessage, 'Lỗi gửi liên hệ');
            e.preventDefault();
        }
    })

    // ********************
    // Wishlist
    //********************* */
    //add-to-wishlist
    $(document).on('click', '.add-to-wishlist-btn', function (e) {
        e.preventDefault();
        let productId = $(this).data('id');

        let urlAddToWishlist = '/wishlist/add';

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        $.ajax({
            url: urlAddToWishlist,
            type: 'POST',
            data: {
                product_id: productId,
            },

            success: function (res) {
                if (res.status) {
                    $('#liton_wishlist_modal_' + productId).modal('show');
                    toastr.success("Đã thêm vào danh sách yêu thích!");
                }
            },

            error: function (xhr) {
                alert('Error filter ajax addToWishlist');
            },
        })
    });

    //xoa san pham khoi wishlist
    $(document).on('click', '.wishlist-product-remove', function (e) {
        e.preventDefault();
        let productId = $(this).data('id');
        let row = $(this).closest('tr');


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        $.ajax({
            url: '/wishlist/remove',
            type: 'POST',
            data: {
                product_id: productId,
            },

            success: function (res) {
                if (res.status) {
                    row.remove();
                    toastr.success("Đã xóa khỏi danh sách yêu thích!");

                    if ($('.wishlist-product-remove').length == 0) {
                        location.reload();
                    }
                }
            },

            error: function (xhr) {
                alert('Error filter ajax removeFromWishlist');
            },
        })
    });

    // ********************
    // Search
    //********************* */
    //voice search

    //kiem tra trình duyệt có hỗ trợ web speech API hay không
    if ('SpeechRecognition' in window || 'webkitSpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        let recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
        recognition.lang = 'vi-VN';
        recognition.continueous = true;
        recognition.interimResults = true;

        let isRecording = false;

        $('#voice-search').on('click', function (e) {
            if (isRecording) {
                recognition.stop();
                $('#voice-search').removeClass('fa-microphone-slash').addClass('fa-microphone');
                // isRecording = false;
            } else {
                recognition.start();
                $('#voice-search').removeClass('fa-microphone').addClass('fa-microphone-slash');
                // isRecording = true;
            }
        });

        recognition.onstart = function () {
            console.log('Voice recognition started');
            $('#voice-search').removeClass('fa-microphone').addClass('fa-microphone-slash');
            isRecording = true;
        }

        recognition.onend = function () {
            console.log('Voice recognition ended');
            $('#voice-search').removeClass('fa-microphone-slash').addClass('fa-microphone');
            isRecording = false;
        }

        recognition.onerror = function (event) {
            console.error('Voice recognition error', event);
            $('#voice-search').removeClass('fa-microphone-slash').addClass('fa-microphone');
            isRecording = false;
            toastr.error('Lỗi nhận dạng giọng nói. Vui lòng thử lại.');
        }

        // recognition.onresult = function(event){
        //     let transcript = event.results[0][0].transcript;

        //     if(event.results[0].isFinal){
        //         $('input[name="search"]').val(transcript);
        //         $('#search-form').submit();
        //     } else {
        //         $('input[name="search"]').val(transcript);
        //     }
        // }
        recognition.onresult = function (event) {
            let transcript = '';
            for (let i = event.resultIndex; i < event.results.length; i++) {
                transcript += event.results[i][0].transcript;
            }
            transcript = transcript.trim();

            $('input[name="keyword"]').val(transcript);

            // Nếu kết quả cuối cùng, submit form
            if (event.results[event.results.length - 1].isFinal) {
                $('#search-form').submit();
            }
        };
    } else {
        $('#voice-search').hide();
    }

})