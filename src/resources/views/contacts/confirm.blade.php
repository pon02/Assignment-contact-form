@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/contacts/confirm.css') }}" />
@endsection

@section('content')
<div class="confirm__content">
  <div class="section-title">
    <h2>Confirm</h2>
  </div>

  <div class="confirm-table">
    <table class="confirm-table__inner">
      <tr class="confirm-table__row">
        <th class="confirm-table__header">お名前</th>
        <td class="confirm-table__data">{{ $contact['last_name'] . "　" . $contact['first_name'] }}</td>
      </tr>

      <tr class="confirm-table__row">
        <th class="confirm-table__header">性別</th>
        <td class="confirm-table__data">
          @if($contact['gender'] == 1)
            男性
          @elseif($contact['gender'] == 2)
            女性
          @else
            その他
          @endif
        </td>
      </tr>

      <tr class="confirm-table__row">
        <th class="confirm-table__header">メールアドレス</th>
        <td class="confirm-table__data">{{ $contact['email'] }}</td>
      </tr>

      <tr class="confirm-table__row">
        <th class="confirm-table__header">電話番号</th>
        <td class="confirm-table__data">{{ $contact['tel'] }}</td>
      </tr>

      <tr class="confirm-table__row">
        <th class="confirm-table__header">住所</th>
        <td class="confirm-table__data">{{ $contact['address'] }}</td>
      </tr>

      <tr class="confirm-table__row">
        <th class="confirm-table__header">建物名</th>
        <td class="confirm-table__data">{{ $contact['building'] }}</td>
      </tr>

      <tr class="confirm-table__row">
        <th class="confirm-table__header">お問い合わせの種類</th>
        <td class="confirm-table__data">{{ $contact['category_name'] }}</td>
      </tr>

      <tr class="confirm-table__row">
        <th class="confirm-table__header">お問い合わせ内容</th>
        <td class="confirm-table__data">{{ $contact['detail'] }}</td>
      </tr>

    </table>
  </div>

  <div class="button">
    {{-- ✅ 送信ボタン --}}
    <div class="confirm__button">
      <form class="form" method="post" action="{{ route('contacts.store') }}">
        @csrf
        <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
        <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
        <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
        <input type="hidden" name="email" value="{{ $contact['email'] }}">
        <input type="hidden" name="tel" value="{{ $contact['tel'] }}">
        <input type="hidden" name="address" value="{{ $contact['address'] }}">
        <input type="hidden" name="building" value="{{ $contact['building'] }}">
        <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
        <input type="hidden" name="detail" value="{{ $contact['detail'] }}">
        <button
          type="submit"
          class="confirm__button-submit">
          送信
        </button>
      </form>
    </div>

    {{-- ✅ 修正ボタン --}}
    <div class="home__button">
      <form class="form" method="post" action="{{ route('contacts.back') }}">
        @csrf
        <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
        <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
        <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
        <input type="hidden" name="email" value="{{ $contact['email'] }}">
        <input type="hidden" name="tel1" value="{{ substr($contact['tel'], 0, 3) }}">
        <input type="hidden" name="tel2" value="{{ substr($contact['tel'], 3, 4) }}">
        <input type="hidden" name="tel3" value="{{ substr($contact['tel'], 7) }}">
        <input type="hidden" name="address" value="{{ $contact['address'] }}">
        <input type="hidden" name="building" value="{{ $contact['building'] }}">
        <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
        <input type="hidden" name="detail" value="{{ $contact['detail'] }}">
        <button
          type="submit"
          class="home__button-link">
          修正
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
