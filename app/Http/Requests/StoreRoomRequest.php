<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'room_code' => [
                'required',
                'string',
                'max:20',
                'unique:rooms,room_code',
            ],

            'room_name' => [
                'required',
                'string',
                'max:100',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive', 'maintenance']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'room_code.required' => 'Vui lòng nhập mã phòng.',
            'room_code.unique' => 'Mã phòng đã tồn tại.',
            'room_code.max' => 'Mã phòng tối đa 20 ký tự.',
            'room_name.required' => 'Vui lòng nhập tên phòng.',
            'room_name.max' => 'Tên phòng tối đa 100 ký tự.',
            'status.required' => 'Vui lòng chọn trạng thái phòng.',
            'status.in' => 'Trạng thái phòng không hợp lệ.',
        ];
    }
}
