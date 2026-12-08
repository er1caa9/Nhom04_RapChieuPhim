<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShowtimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'movie_id' => [
    'required',
    Rule::exists('movies', 'id')
        ->whereNull('deleted_at')
        ->where(function ($query) {
            if ($this->input('status') === 'scheduled') {
                $query->whereIn('status', [
                    'now_showing',
                    'coming_soon',
                ]);
            }
        }),
],

'room_id' => [
    'required',
    Rule::exists('rooms', 'id')
        ->whereNull('deleted_at')
        ->where('status', 'active'),
],
            'start_at' => ['required', 'date', 'after:now'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'base_price' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'status' => ['required', 'in:scheduled,cancelled,completed'],
        ];
    }

    public function messages(): array
    {
        return [
            'movie_id.required' => 'Vui lòng chọn phim.',
'movie_id.exists' => 'Phim không tồn tại hoặc không đủ điều kiện lên lịch.',
            'room_id.required' => 'Vui lòng chọn phòng chiếu.',
'room_id.exists' => 'Phòng chiếu không tồn tại hoặc đang ngừng hoạt động.',            'start_at.required' => 'Vui lòng nhập thời gian bắt đầu.',
            'start_at.after' => 'Thời gian bắt đầu phải ở tương lai.',
            'end_at.required' => 'Vui lòng nhập thời gian kết thúc.',
            'end_at.after' => 'Thời gian kết thúc phải sau thời gian bắt đầu.',
            'base_price.required' => 'Vui lòng nhập giá vé.',
            'base_price.numeric' => 'Giá vé phải là số.',
            'base_price.min' => 'Giá vé không được âm.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái suất chiếu không hợp lệ.',
        ];
    }
}
