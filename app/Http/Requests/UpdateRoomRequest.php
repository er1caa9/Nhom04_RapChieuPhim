<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $room = $this->route('room');

        return [
            'room_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('rooms', 'room_code')->ignore($room->id),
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
            'room_name.required' => 'Vui lòng nhập tên phòng.',
            'status.required' => 'Vui lòng chọn trạng thái phòng.',
            'status.in' => 'Trạng thái phòng không hợp lệ.',
        ];
    }
}
