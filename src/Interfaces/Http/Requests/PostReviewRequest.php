<?php

namespace Src\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostReviewRequest extends FormRequest
{
    /**
     * Xác định người dùng có quyền thực hiện request này không.
     */
    public function authorize(): bool
    {
        // Phụ thuộc vào middleware auth:api bảo vệ route
        return true;
    }

    /**
     * Các quy tắc validation cho việc gửi đánh giá.
     */
    public function rules(): array
    {
        return [
            'receiver_id' => ['required', 'integer', 'exists:users,id'],
            'rating'      => ['required', 'integer', 'min:1', 'max:5'],
            'comment'     => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Tùy chỉnh thông báo lỗi (Tiếng Việt).
     */
    public function messages(): array
    {
        return [
            'receiver_id.required' => 'ID người nhận là bắt buộc.',
            'receiver_id.exists'   => 'Người dùng được đánh giá không tồn tại.',
            'rating.required'      => 'Vui lòng chọn số sao đánh giá.',
            'rating.integer'       => 'Điểm đánh giá phải là số nguyên.',
            'rating.min'           => 'Điểm đánh giá tối thiểu là 1 sao.',
            'rating.max'           => 'Điểm đánh giá tối đa là 5 sao.',
            'comment.max'          => 'Nội dung đánh giá không được vượt quá 1000 ký tự.',
        ];
    }
}
