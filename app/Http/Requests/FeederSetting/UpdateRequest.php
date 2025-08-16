<?php

namespace App\Http\Requests\FeederSetting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'username' => 'required',
            'password' => 'required',
            'url' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
            'url.required' => 'Url harus diisi'
        ];
    }

    public function getData()
    {
        $urlLive = $this->url . ':3003/ws/live2.php';
        $urlSandbox = $this->url . ':3003/ws/sandbox2.php';

        return collect($this->safe()->except(['url', 'password']))
            ->merge([
                'password' => Crypt::encryptString($this->password),
                'url_live' => $urlLive,
                'url_sandbox' => $urlSandbox,
                'mode' => 'live'
            ])
            ->toArray();
    }
}
