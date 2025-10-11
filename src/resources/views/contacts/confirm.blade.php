@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/contacts/confirm.css') }}" />
@endsection

@section('content')
<div class="confirm__content">
  <div class="section-title">
    <h2>Confirm</h2>
  </div>

  <form class="form" method="post" action="{{ url('/contacts') }}">
    @csrf
    <div class="confirm-table">
      <table class="confirm-table__inner">
        <tr class="confirm-table__row">
          <th class="confirm-table__header">お名前</th>
          <td class="confirm-table__data">{{ $contact['last_name'] . "　" . $contact['first_name'] }}</td>
          <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
          <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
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
          <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
        </tr>

        <tr class="confirm-table__row">
          <th class="confirm-table__header">メールアドレス</th>
          <td class="confirm-table__data">{{ $contact['email'] }}</td>
          <input type="hidden" name="email" value="{{ $contact['email'] }}">
        </tr>

        <tr class="confirm-table__row">
          <th class="confirm-table__header">電話番号</th>
          <td class="confirm-table__data">{{ $contact['tel'] }}</td>
          <input type="hidden" name="tel" value="{{ $contact['tel'] }}">
        </tr>

        <tr class="confirm-table__row">
          <th class="confirm-table__header">住所</th>
          <td class="confirm-table__data">{{ $contact['address'] }}</td>
          <input type="hidden" name="address" value="{{ $contact['address'] }}">
        </tr>

        <tr class="confirm-table__row">
          <th class="confirm-table__header">建物名</th>
          <td class="confirm-table__data">{{ $contact['building'] }}</td>
          <input type="hidden" name="building" value="{{ $contact['building'] }}">
        </tr>

        <tr class="confirm-table__row">
          <th class="confirm-table__header">お問い合わせの種類</th>
          <td class="confirm-table__data">{{ $contact['category_name'] }}</td>
          <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
        </tr>

        <tr class="confirm-table__row">
          <th class="confirm-table__header">お問い合わせ内容</th>
          <td class="confirm-table__data">{{ $contact['detail'] }}</td>
          <input type="hidden" name="detail" value="{{ $contact['detail'] }}">
        </tr>

      </table>
    </div>

    <div class="button">
      {{-- ✅ 送信ボタン --}}
      <div class="confirm__button">
        <button
          type="submit"
          class="confirm__button-submit">
          送信
        </button>
      </div>

      {{-- ✅ 修正ボタン --}}
      <div class="home__button">
        <button
          type="submit"
          name="back"
          value="true"
          class="home__button-link"
          action="/confirm">
          修正
        </button>
      </div>
    </div>
  </form>
</div>
@endsection
