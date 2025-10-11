<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name'  => ['required', 'string', 'max:255'],
            'last_name'   => ['required', 'string', 'max:255'],
            'gender'      => ['required', 'integer', 'between:1,3'],
            'email'       => ['required', 'string', 'max:255', 'email'],
            'tel1'        => ['required', 'digits_between:2,4', 'numeric'],
            'tel2'        => ['required', 'digits_between:2,4', 'numeric'],
            'tel3'        => ['required', 'digits_between:3,4', 'numeric'],
            'address'     => ['required', 'string', 'max:255'],
            'category_id' => ['required'],
            'detail'      => ['required', 'max:120'],
        ];
    }

    public function messages()
    {
        return [
            'first_name.required'  => '名を入力してください',
            'last_name.required'   => '姓を入力してください',
            'gender.required'      => '性別を選択してください',
            'email.required'       => 'メールアドレスを入力してください',
            'email.email'          => 'メールアドレスはメール形式で入力してください',
            'tel1.required'        => '電話番号を入力してください',
            'tel2.required'        => '電話番号を入力してください',
            'tel3.required'        => '電話番号を入力してください',
            'address.required'     => '住所を入力してください',
            'category_id.required' => 'お問い合わせの種類を選択してください',
            'detail.required'      => 'お問い合わせ内容を入力してください',
            'detail.max'           => 'お問い合せ内容は120文字以内で入力してください',
        ];
    }

    protected function prepareForValidation()
    {
        $tel = $this->tel1 . $this->tel2 . $this->tel3;
        $this->merge([
            'tel' => $tel,
        ]);
    }
}
