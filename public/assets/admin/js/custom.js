$(document).ready(function () {

    //**********************************
    // MANAGEMENT USERS
    // ********************************* */

    //upgrade user to staff
    $(document).on('click', '.upgradeStaff', function (e) {
        let button = $(this);
        let userId = button.data('userid');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });
        $.ajax({
            url: '/admin/user/upgrade',
            type: 'POST',
            data: {
                user_id: userId,
            },
            success: function (response) {
                if (response.status) {
                    //upgrade to staff success
                    toastr.success(response.message);
                    button.closest('.profile_view').find('.brief i').text('STAFF');
                    button.closest('.profile_view').find('.changeStatus').hide();
                    button.hide();
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr, status, error) { // Thêm 3 tham số lỗi để debug tốt hơn
                // Lấy thông báo lỗi cụ thể hơn nếu có
                let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : status + ' ' + error;
                toastr.error('Lỗi: ' + errorMessage);
                console.log(xhr.responseText); // Để xem chi tiết lỗi 404/419
            }
        });
    });

    $(document).on('click', '.changeStatus', function (e) {
        let button = $(this);
        let userId = button.data('userid');
        let newStatus = button.data('status');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });
        $.ajax({
            url: '/admin/user/update-status',
            type: 'POST',
            data: {
                user_id: userId,
                status: newStatus,
            },
            success: function (response) {
                if (response.status) {
                    //change status success
                    toastr.success(response.message);
                    // status == "banned" ? button.text("Đã chặn") : button.text("Đã xóa");
                    if (newStatus === 'banned') {
                        button.text("Đã khóa");
                        button.removeClass('btn-warning').addClass('btn-secondary');
                    } else if (newStatus === 'deleted') {
                        button.text("Đã xóa");
                        button.removeClass('btn-danger').addClass('btn-secondary');
                    }
                    button.addClass("disabled").prop("disabled", true);

                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr, status, error) { // Thêm 3 tham số lỗi để debug tốt hơn
                // Lấy thông báo lỗi cụ thể hơn nếu có
                let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : status + ' ' + error;
                toastr.error('Lỗi: ' + errorMessage);
                console.log(xhr.responseText); // Để xem chi tiết lỗi 404/419
            }
        });
    });

    //**********************************
    // MANAGEMENT CATEGORIES
    // ********************************* */

    //preview image before upload
    $('#category-image').change(function () {
        let file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $('#image-preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        } else {
            $('#image-preview').attr('src', '');
        }
    });

    // $('.category-image-input').change(function () {
    //     let file = this.files[0];
    //     if (file) {
    //         let reader = new FileReader();
    //         reader.onload = function (e) {
    //             $('#image-preview').attr('src', e.target.result);
    //         }
    //         reader.readAsDataURL(file);
    //     } else {
    //         $('#image-preview').attr('src', '');
    //     }
    // });

    // Xem trước ảnh khi chọn file mới


    //reset ảnh
    $('.btn-reset').click(function () {
        let form = $(this).closest('form');
        form.trigger('reset');
        form.find('input[type="file"]').val('');

        form.find('#image-preview-container').empty();

        form.find('#image-preview').attr('src', '');
    })

    //preview image before upload for edit category
    $(".category-image-input").change(function () {
        let file = this.files[0];
        let categoryId = $(this).data("id");
        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $('.image-preview').each(function () {
                    if ($(this).closest(".modal").attr("id") === "modalUpdate-" + categoryId) {
                        $(this).attr("src", e.target.result);
                    }
                });
            }
            reader.readAsDataURL(file);
        } else {
            $("#image-preview").attr("src", "");
        }
    });

    //update category
    $(document).on('click', '.btn-update-submit-category', function (e) {
        e.preventDefault();

        let button = $(this);
        let categoryId = button.data('id');
        let form = button.closest('.modal').find('form');
        let formData = new FormData(form[0]);

        formData.append('category_id', categoryId);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'POST',
            url: '/admin/category/update',
            data: formData,
            contentType: false,
            processData: false,

            beforeSend: function () {
                button.prop('disabled', true);
                button.text('Đang cập nhật...');
            },
            success: function (res) {
                if (res.status) {
                    toastr.success(res.message);
                    let category = res.data;
                    let category_id = category.id;

                    //render HTML mới cho update
                    let newRow =
                        `<tr id="category-row-${category_id}">
                            <td>
                                <img src="${category.image ? category.image : '/images/no-image.png'}"
                                    alt="${category.name}"
                                    class="category-image"
                                    width="100">
                            </td>
                            <td>${category.name}</td>
                            <td>${category.slug}</td>
                            <td>${category.description ?? ''}</td>
                            <td>
                                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalUpdate-${category_id}">
                                    <i class="fa fa-edit"></i> Chỉnh sửa
                                </a>
                            </td>
                            <td>
                                <a href="#" class="btn btn-danger btn-sm btn-delete-category" data-id="${category_id}">
                                    <i class="fa fa-trash"></i> Xóa
                                </a>
                            </td>
                        </tr>`;

                    //thay vào hàng cũ
                    $(`#category-row-${category_id}`).replaceWith(newRow);

                    $('#modalUpdate-' + categoryId).modal('hide');

                } else {
                    toastr.error(res.message);
                }
            },
            error: function (xhr) {
                console.error(xhr);
                let err = xhr.responseJSON?.message || 'Đã có lỗi xảy ra, vui lòng thử lại.';
                toastr.error(err);
            },
            complete: function () {
                button.prop('disabled', false).text('Chỉnh sửa');
            }
        });
    })

    //delete category
    $(document).on('click', '.btn-delete-submit-category', function (e) {
        e.preventDefault();
        let button = $(this);
        let categoryId = button.data('id');
        let row = button.closest('tr');

        if (confirm("Bạn có chắc chắn muốn xóa danh mục này?")) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                }
            });

            $.ajax({
                url: "/admin/category/delete",
                type: "POST",
                data: {
                    category_id: categoryId,
                },

                success: function (res) {
                    if (res.status) {
                        toastr.success(res.message);
                        row.fadeOut(300, function () {
                            $(this).remove();
                        });
                    }
                    else {
                        toastr.error(res.message);
                    }
                },
                error: function (xhr, status, error) {
                    alert('Có lỗi xảy ra, vui lòng thử lại! Lỗi: ' + error);
                },
            })
        }
    });


    //**********************************
    // MANAGEMENT CATEGORIES
    // ********************************* */
    //preview image before upload
    $('#product-images').on('change', function (e) {
        let files = e.target.files;
        let previewContainer = $('#image-preview-container');

        previewContainer.empty(); //Xóa preview cũ

        if (files.lenght === 0) {
            previewContainer.append('<p>Không có ảnh nào được chọn</p>');
            return;
        }

        $.each(files, function (index, file) {
            let render = new FileReader();
            render.onload = function (e) {
                const img = $('<img>').attr('src', e.target.result)
                    .attr('alt', file.name)
                    .addClass('image-preview');
                previewContainer.append(img);
            };

            render.readAsDataURL(file);
        })
    });


    //**********************************
    // MANAGEMENT PRODUCTS
    // ********************************* */
    //preview anh san pham
    $('.product-images').on('change', function (e) {
        let files = e.target.files;
        let productId = $(this).data('id');
        let previewContainer = $('#image-preview-container-' + productId);

        previewContainer.empty(); //Xóa preview cũ

        if (files.lenght === 0) {
            previewContainer.append('<p>Không có ảnh nào được chọn</p>');
            return;
        }

        $.each(files, function (index, file) {
            let render = new FileReader();
            render.onload = function (e) {
                const img = $('<img>').attr('src', e.target.result)
                    .attr('alt', file.name)
                    .addClass('image-preview');
                previewContainer.append(img);
            };

            render.readAsDataURL(file);
        })
    });

    //cap nhat san pham
    $(document).on('click', '.btn-update-submit-product', function (e) {
        e.preventDefault();

        let button = $(this);
        let productId = button.data('id');
        let form = button.closest('.modal').find('form');
        let formData = new FormData(form[0]);

        formData.append('product_id', productId);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'POST',
            url: '/admin/product/update',
            data: formData,
            contentType: false,
            processData: false,

            beforeSend: function () {
                button.prop('disabled', true);
                button.text('Đang cập nhật...');
            },
            success: function (res) {
                if (res.status) {

                    let product = res.data;

                    let imageSrc = product.images.length > 0 ? product.images[0] : 'storage/uploads/products/default_product_img.jpg';

                    let formattedPrice = new Intl.NumberFormat('vi-VN').format(product.price);

                    //render HTML mới cho update
                    let newRow = `
                    <tr id="product-row-${product.id}">
                        <td>
                            <img src="${imageSrc}"
                                alt="${product.name}"
                                class="image-product" width="80">
                        </td>
                        <td>${product.name}</td>
                        <td><strong>${product.category_name}</strong></td>
                        <td>${product.slug}</td>
                        <td>${product.description ?? ''}</td>
                        <td>${product.stock}</td>
                        <td data-order="${product.price}">${formattedPrice}</td>
                        <td>${product.unit}</td>
                        <td>${product.status === 'in_stock' ? 'Còn hàng' : 'Hết hàng'}</td>
                        <td>
                            <a href="#" class="btn-app btn btn-primary btn-sm" 
                                data-toggle="modal" data-target="#modalUpdate-${product.id}">
                                <i class="fa fa-edit"></i> Chỉnh sửa
                            </a>
                        </td>
                        <td>
                            <a href="#" class="btn-app btn btn-danger btn-sm btn-delete-submit-product"
                                data-id="${product.id}">
                                <i class="fa fa-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                `;

                    // Thay hàng cũ bằng hàng mới
                    $(`#product-row-${product.id}`).replaceWith(newRow);
                    toastr.success(res.message);
                    // Ẩn modal
                    $(`#modalUpdate-${product.id}`).modal('hide');
                } else {
                    toastr.error(res.message);
                }
            },
            error: function (xhr) {
                console.error(xhr);
                let err = xhr.responseJSON?.message || 'Đã có lỗi xảy ra, vui lòng thử lại.';
                toastr.error(err);
            },
            complete: function () {
                button.prop('disabled', false).text('Chỉnh sửa');
            }
        });
    });

    //delete product
    $(document).on('click', '.btn-delete-submit-product', function (e) {
        e.preventDefault();
        let button = $(this);
        let productId = button.data('id');
        let row = button.closest('tr');

        if (confirm("Bạn có chắc chắn muốn xóa sản phẩm này?")) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                }
            });

            $.ajax({
                url: "/admin/product/delete",
                type: "POST",
                data: {
                    product_id: productId,
                },

                success: function (res) {
                    if (res.status) {
                        toastr.success(res.message);
                        row.fadeOut(300, function () {
                            $(this).remove();
                        });
                    }
                    else {
                        toastr.error(res.message);
                    }
                },
                error: function (xhr, status, error) {
                    alert('Có lỗi xảy ra, vui lòng thử lại! Lỗi: ' + error);
                },
            })
        }
    });

    //**********************************
    // MANAGEMENT ORDERS
    // ********************************* */
    //cập nhật trạng thái
    $(document).on('click', '.confirm-order', function (e) {
        e.preventDefault();
        let button = $(this);
        let order_id = button.data('id');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'post',
            url: '/admin/order/confirm',
            data: {
                order_id: order_id,
            },
            success: function (res) {
                if (res.status) {
                    toastr.success(res.message);
                    button.closest('tr').find('.order-status').html(
                        '<span class="custom-badge badge badge-info">Đang xử lý</span>'
                    );
                    button.hide();
                } else {
                    toastr.error(res.message);
                }

            },
            error: function (xhr, status, error) {
                alert('Có lỗi xảy ra, vui lòng thử lại! Lỗi: ' + error);
            },
        });
    });

    //Gửi hóa đơn qua email
    $(document).on('click', '.send-invoice-email', function (e) {
        e.preventDefault();
        let button = $(this);
        let orderId = button.data('id');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'post',
            url: '/admin/order-detail/send-invoice-email',
            data: {
                order_id: orderId,
            },
            success: function (res) {
                if (res.status) {
                    toastr.success(res.message);
                    button.remove();
                } else {
                    toastr.error(res.message);
                }

            },
            error: function (xhr, status, error) {
                alert('Có lỗi xảy ra, vui lòng thử lại! Lỗi: ' + error);
            },
        });
    });

    $(document).on('click', '.cancel-order', function (e) {
        e.preventDefault();

        let button = $(this);
        let orderId = button.data('id');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'post',
            url: '/admin/order-detail/cancel-order',
            data: {
                order_id: orderId,
            },
            success: function (res) {
                if (res.status) {
                    toastr.success(res.message);
                    button.remove();
                } else {
                    toastr.error(res.message);
                }

            },
            error: function (xhr, status, error) {
                alert('Có lỗi xảy ra, vui lòng thử lại! Lỗi: ' + error);
            },
        });
    });


    //**********************************
    // MANAGEMENT CONTACTS
    // ********************************* */

    //khởi tạo ckeditor
    if ($('#editor-contact').length) {
        if (CKEDITOR.instances['editor-contact']) {
            CKEDITOR.instances['editor-contact'].destroy(true);
        }
        CKEDITOR.replace("editor-contact", {
            versionCheck: false
        });
    }

    $(document).on('click', '.contact-item', function (e) {
        e.preventDefault();
        let contactName = $(this).data('name');
        let contactEmail = $(this).data('email');
        let contactMessage = $(this).data('message');
        let contactId = $(this).data('id');
        let contactIsReplied = $(this).attr('data-is_replied');

        $('.mail_view .inbox-body .sender-info strong').text(contactName);
        $('.mail_view .inbox-body .sender-info span').text('(' + contactEmail + ')');
        $('.mail_view .view-mail p').text(contactMessage);

        $('.mail_view').show();

        if (contactIsReplied != 0) {
            $('#compose').hide();
        } else {
            //Thêm data-email vào button trả lời
            $('.send-reply-contact').attr('data-email', contactEmail);
            $('.send-reply-contact').attr('data-id', contactId);
            $('#compose').show();
        }
    });

    //gửi mail
    $(document).on('click', '.send-reply-contact', function (e) {
        e.preventDefault();
        let button = $(this);
        let email = button.data('email');
        let contact_id = button.data('id');
        let message = CKEDITOR.instances['editor-contact'].getData();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'post',
            url: '/admin/contact/reply',
            data: {
                email: email,
                message: message,
                contact_id: contact_id,
            },
            beforeSend: function () {
                button.attr('disabled', true).text('Đang gửi...');
            },
            success: function (res) {
                if (res.status) {
                    toastr.success(res.message);
                    $('.mail_view').hide();
                    $('#compose').hide();
                    CKEDITOR.instances['editor-contact'].setData('');
                    // $('#editor-contact').empty();

                    let contactItem = $('.contact-item[data-id="' + contact_id + '"]');
                    contactItem.attr('data-is_replied', '1');

                    contactItem.find('i.fa-circle').css('color', 'green');

                    $('.compose').slideToggle();
                    button.removeAttr('data-email')
                        .removeAttr('data-id')
                } else {
                    toastr.error(res.message);
                }
            },
            error: function (xhr, status, error) {
                alert('Có lỗi xảy ra, vui lòng thử lại! Lỗi: ' + error);
            },
            complete: function () {
                button.attr('disabled', false).text('Gửi Mail'); // Bật lại nút
            }
        });
    });

    //**********************************
    // MANAGEMENT PROFILE
    // ********************************* */

    $('.show-form-change-password').on('click', function (e) {
        e.preventDefault();

        $('#change-password').toggle();
        if ($('#change-password').is(':visible')) {
            $(this).text('Đóng');
        } else {
            $(this).text('Đổi mật khẩu');
        }
    });

    $('.update-avatar').on('click', function (e) {
        e.preventDefault();
        $('#avatar').trigger('click');
    });

    $('#avatar').on('change', function (e) {
        let file = e.target.files[0];

        if (file) {
            let render = new FileReader();
            render.onload = function (e) {
                $('#avatar-preview').attr('src', e.target.result);
            };
            render.readAsDataURL(file);

            let formData = new FormData();
            formData.append('type', 'avatar');
            formData.append('avatar', file);
            updateProfile(formData);
        } else {
            $('#avatar-preview').attr('src', '');
        }
    });

    $('#update-profile').submit(function (e) {
        e.preventDefault();
        let valid = true;
        let name = $('#name').val().trim();
        let address = $('#address').val().trim();
        let phone = $('#phone').val().trim();

        if (name.length < 3) {
            toastr.error('Họ tên phải có ít nhất 3 kí tự');
            valid = false;
        }

        let phoneRegex = /^0\d{9}$/;
        if (!phoneRegex.test(phone)) {
            toastr.error('Số điện thoại không hợp lệ!.');
            valid = false;
        }

        if (address === '') {
            toastr.error('Địa chỉ không được để trống!.');
            valid = false;
        }

        if (valid) {
            let formData = new FormData();
            formData.append('type', 'profile');
            formData.append('name', name);
            formData.append('phone', phone);
            formData.append('address', address);
            updateProfile(formData);
        }
    });

    $('#change-password').submit(function (e) {
        e.preventDefault();
        let valid = true;
        let current_password = $('#current_password').val().trim();
        let new_password = $('#new_password').val().trim();
        let confirm_password = $('#confirm_password').val().trim();

        if (current_password.length === '') {
            toastr.error('Vui lòng nhập mật khẩu hiện tại.');
            valid = false;
        }

        if (new_password.length < 6) {
            toastr.error('Mật khẩu mới phải có ít nhất 6 kí tự!.');
            valid = false;
        }

        if (new_password !== confirm_password) {
            toastr.error('Mật khẩu xác nhận không đúng!.');
            valid = false;
        }

        if (valid) {
            let formData = new FormData();
            formData.append('type', 'password');
            formData.append('current_password', current_password);
            formData.append('new_password', new_password);
            formData.append('confirm_password', confirm_password);
            updateProfile(formData);
        }
    });

    function updateProfile(formData) {
        // console.log(formData);
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'post',
            url: '/admin/profile/update',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            // beforeSend: function () {
            //     button.attr('disabled', true).text('Đang gửi...');
            // },
            success: function (res) {
                if (res.status) {
                    toastr.success(res.message);
                    if (formData.get('type') === 'profile') {
                        $('#user-name').text(formData.get('name'));
                        $('#user-address').text(formData.get('address'));
                        $('#user-phone').text(formData.get('phone'));
                    }

                    if (formData.get('type') === 'password') {
                        $('#change-password')[0].reset();
                    }

                    if (formData.get('type') === 'avatar') {
                        $('#avatar-preview').attr('src', res.avatar_url);
                    }
                } else {
                    toastr.error(res.message);
                }
            },
            error: function (xhr, status, error) {
                alert('Có lỗi xảy ra, vui lòng thử lại! Lỗi: ' + error);
            },

        });
    }

    //**********************************
    // MANAGEMENT NOTIFICATIONS
    // ********************************* */
    $(document).on('click', '.notification-item', function(e){
        let notificationId = $(this).data('id');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
            }
        });

        $.ajax({
            type: 'post',
            url: '/admin/notification/read',
            data: {
                notification_id : notificationId,
            },
            dataType: 'json',
            
            success: function (res) {
                if (res.status) {
                } else {
                    toastr.error('Có lỗi xảy ra khi xem thông báo!');
                }
            },
            error: function (xhr, status, error) {
                alert('Có lỗi xảy ra ở xem thông báo, vui lòng thử lại! Lỗi: ' + error);
            },

        });
    })
});