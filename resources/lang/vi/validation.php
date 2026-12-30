<?php

return [
    'required' => 'Vui lòng nhập :attribute.',
    'email' => ':attribute phải là địa chỉ email hợp lệ.',
    'string' => ':attribute phải là chuỗi ký tự.',
    'integer' => ':attribute phải là số nguyên.',
    'confirmed' => ':attribute không khớp với phần xác nhận.',
    'unique' => ':attribute đã được sử dụng.',
    'max' => [
        'string' => ':attribute không được dài quá :max ký tự.',
        'numeric' => ':attribute không được lớn hơn :max.',
    ],
    'min' => [
        'string' => ':attribute phải có ít nhất :min ký tự.',
        'numeric' => ':attribute phải tối thiểu là :min.',
    ],
    'exists' => ':attribute không hợp lệ.',

    'attributes' => [
        'name' => 'họ tên',
        'email' => 'email',
        'password' => 'mật khẩu',
        'password_confirmation' => 'xác nhận mật khẩu',
        'content' => 'nội dung',
        'rating' => 'điểm đánh giá',
        'title' => 'tiêu đề',
        'body' => 'nội dung',
        'quantity' => 'số lượng',
        'customer_name' => 'họ và tên',
        'customer_email' => 'email',
        'customer_phone' => 'số điện thoại',
        'customer_address' => 'địa chỉ',
        'payment_method_id' => 'phương thức thanh toán',
    ],
];
