@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/contacts/index.css') }}">
@endsection

@section('content')
<div class="contact__content">
  <div class="section-title">
    <p>Contact</p>
  </div>

  <form class="form" action="/confirm" method="POST">
    @csrf
    <table class="contact-table">

      <tr class="contact-table__row">
        <th class="contact-table__header">
          お名前 <span class="required">※</span>
        </th>
        <td class="contact-table__data">
          <div class="name-inputs">
            <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="例：山田" class="input-text name-input">
            <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="例：太郎" class="input-text name-input">
          </div>
          <div class="form__error--name">
            <div class="form__error--name-last">
              @error('last_name')
                {{ $message }}
              @enderror
            </div>
            <div class="form__error--name-first">
              @error('first_name')
                {{ $message }}
              @enderror
            </div>
          </div>
        </td>
      </tr>

      <tr class="contact-table__row">
        <th class="contact-table__header">性別 <span class="required">※</span></th>
        <td class="contact-table__data gender-options">
          <label><input type="radio" name="gender" value="1" {{ old('gender') == 1 ? 'checked' : '' }}> 男性</label>
          <label><input type="radio" name="gender" value="2" {{ old('gender') == 2 ? 'checked' : '' }}> 女性</label>
          <label><input type="radio" name="gender" value="3" {{ old('gender') == 3 ? 'checked' : '' }}> その他</label>
          <div class="form__error">
            @error('gender')
              {{ $message }}
            @enderror
          </div>
        </td>
      </tr>

      <tr class="contact-table__row">
        <th class="contact-table__header">メールアドレス <span class="required">※</span></th>
        <td class="contact-table__data">
          <input type="email" name="email" value="{{ old('email') }}" placeholder="例：test@example.com" class="input-text">
          <div class="form__error">
            @error('email')
              {{ $message }}
            @enderror
          </div>
        </td>
      </tr>

      <tr class="contact-table__row">
        <th class="contact-table__header">電話番号 <span class="required">※</span></th>
        <td class="contact-table__data">
          <div class="tel-inputs">
            <input type="text" name="tel1" value="{{ old('tel1') }}" class="input-text tel-input" maxlength="3" placeholder="080" > -
            <input type="text" name="tel2" value="{{ old('tel2') }}" class="input-text tel-input" maxlength="4" placeholder="1234"> -
            <input type="text" name="tel3" value="{{ old('tel3') }}" class="input-text tel-input" maxlength="4" placeholder="5678">
          </div>
          <div class="form__error">
            @error('tel')
              {{ $message }}
            @enderror
          </div>
        </td>
      </tr>

      <tr class="contact-table__row">
        <th class="contact-table__header">住所<span class="required">※</span></th>
        <td class="contact-table__data">
          <input type="text" name="address" value="{{ old('address') }}" placeholder="例：東京都渋谷区千駄ヶ谷1-2-3" class="input-text">
          <div class="form__error">
            @error('address')
              {{ $message }}
            @enderror
          </div>
        </td>
      </tr>

      <tr class="contact-table__row">
        <th class="contact-table__header">建物名</th>
        <td class="contact-table__data">
          <input type="text" name="building" value="{{ old('building') }}" placeholder="例：千駄ヶ谷マンション101" class="input-text">
          <div class="form__error">
            @error('building')
              {{ $message }}
            @enderror
          </div>
        </td>
      </tr>

      <tr class="contact-table__row">
        <th class="contact-table__header">お問い合わせの種類 <span class="required">※</span></th>
        <td class="contact-table__data">
          <div class="input-select-wrapper">
            <select name="category_id" class="input-select">
              <option value="" >選択してください</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                  {{ $category->content }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="form__error">
            @error('category_id')
              {{ $message }}
            @enderror
          </div>
        </td>
      </tr>

      <tr class="contact-table__row">
        <th class="contact-table__header">お問い合わせ内容 <span class="required">※</span></th>
        <td class="contact-table__data">
          <textarea name="detail" class="input-textarea" placeholder="お問い合わせ内容をご記入ください">{{ old('detail') }}</textarea>
          <div class="form__error">
            @error('detail')
              {{ $message }}
            @enderror
          </div>
        </td>
      </tr>
    </table>

    <div class="form__button">
      <button type="submit" class="form__button-submit">確認画面</button>
    </div>
  </form>
</div>
@endsection
