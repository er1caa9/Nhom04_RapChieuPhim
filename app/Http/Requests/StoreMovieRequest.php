<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'duration' => [
                'required',
                'integer',
                'min:1',
                'max:600',
            ],

            'release_date' => [
                'nullable',
                'date',
            ],

            'age_rating' => [
                'nullable',
                'string',
                'max:10',
            ],

            'director' => [
                'nullable',
                'string',
                'max:255',
            ],

            'cast' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'trailer_url' => [
                'nullable',
                'url',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'now_showing',
                    'coming_soon',
                    'inactive',
                ]),
            ],

            'genres' => [
                'required',
                'array',
                'min:1',
            ],

            'genres.*' => [
                'integer',
                'distinct',
                'exists:genres,id',
            ],

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tên phim.',
            'title.max' => 'Tên phim không được vượt quá 255 ký tự.',

            'duration.required' => 'Vui lòng nhập thời lượng phim.',
            'duration.integer' => 'Thời lượng phải là số nguyên.',
            'duration.min' => 'Thời lượng phải lớn hơn 0.',

            'release_date.date' => 'Ngày khởi chiếu không hợp lệ.',

            'trailer_url.url' => 'Đường dẫn trailer không hợp lệ.',

            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái phim không hợp lệ.',

            'genres.required' => 'Vui lòng chọn ít nhất một thể loại.',
            'genres.min' => 'Phim phải có ít nhất một thể loại.',
            'genres.*.exists' => 'Thể loại được chọn không tồn tại.',

            'poster.image' => 'Poster phải là tệp hình ảnh.',
            'poster.mimes' => 'Poster chỉ nhận JPG, JPEG, PNG hoặc WEBP.',
            'poster.max' => 'Dung lượng poster tối đa là 4MB.',
        ];
    }
}
