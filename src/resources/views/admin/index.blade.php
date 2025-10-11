@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endsection

@section('nav')
@if (Auth::check())
<li class="header-nav__item">
  <form class="form" action="{{ route('logout') }}" method="post">
    @csrf
    <button class="header-nav__button">logout</button>
  </form>
</li>
@endif
@endsection

@section('content')
<div class="admin__content">
  <div class="admin__heading">Admin</div>

  {{-- ===== 検索フォーム ===== --}}
  <form action="{{ url('/contacts/search') }}" method="get" class="search-form">
    @csrf
    <div class="search-form__item">
      <div class="search-form__item--keyword">
        <input class="search-form__item--input" type="text" name="keyword" placeholder="名前やメールアドレスを入力してください" value="{{ request('keyword') }}">
      </div>
      <div class="search-form__item--gender">
        <div class="date-wrapper">
          <select name="gender" id="gender" class="search-form__item--select">
            <option value="">性別</option>
            <option value="1" {{ request('gender') == 1 ? 'selected' : '' }}>男性</option>
            <option value="2" {{ request('gender') == 2 ? 'selected' : '' }}>女性</option>
            <option value="3" {{ request('gender') == 3 ? 'selected' : '' }}>その他</option>
          </select>
        </div>
      </div>
      <div class="search-form__item--category-id">
        <div class="date-wrapper">
          <select name="category_id" id="category_id" class="search-form__item--select">
            <option value="">お問い合わせの種類</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->content }}
              </option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="search-form__item--date">
        <div class="date-wrapper">
          <input type="date" name="date" id="date" value="{{ request('date') }}" class="search-form__item--select">
        </div>
      </div>
    </div>
    <div class="search-form__button">
      <button type="submit" class="search-form__button--search">検索</button>
    </div>
    <div class="search-form__button">
      <a href="{{ url('/admin') }}" class="search-form__button--reset">リセット</a>
    </div>
  </form>
  <div class="function">
    <div class="function__item">
      <a href="{{ route('contacts.export', [
        'category_id' => request('category_id'),
        'gender' => request('gender'),
        'date' => request('date'),
        'keyword' => request('keyword'),
      ]) }}" class="search-form__button--export">エクスポート</a>

    </div>
    {{-- ===== ページネーション ===== --}}
    <div class="function__item">
      {{ $contacts->links('vendor.pagination.default') }}
    </div>
  </div>

  {{-- ===== 一覧テーブル ===== --}}
  <div class="contacts-table">
    <table class="contact-table__inner">
      <tr class="contact-table__row">
        <th class="contact-table__header">お名前</th>
        <th class="contact-table__header">性別</th>
        <th class="contact-table__header">メールアドレス</th>
        <th class="contact-table__header">お問い合わせの種類</th>
        <th class="contact-table__header"></th>
      </tr>
      @foreach ($contacts as $contact)
        <tr class="contacts-table__row">
          <td class="contact-table__item">{{ $contact->last_name }} {{ $contact->first_name }}</td>
          <td class="contact-table__item">
            @if($contact->gender == 1)
              男性
            @elseif($contact->gender == 2)
              女性
            @else
              その他
            @endif
          </td>
          <td class="contact-table__item">{{ $contact->email }}</td>
          <td class="contact-table__item">{{ $contact->category->content ?? '-' }}</td>
          <td class="contact-table__item">
            <a href="javascript:void(0)" class="button__detail" data-id="{{ $contact->id }}" data-name="{{ $contact->last_name }} {{ $contact->first_name }}" data-gender="{{ $contact->gender }}" data-email="{{ $contact->email }}" data-tel="{{ $contact->tel }}" data-address="{{ $contact->address }}" data-building="{{ $contact->building }}" data-category="{{ $contact->category->content ?? '-' }}" data-detail="{{ $contact->detail }}">詳細</a>
          </td>
        </tr>
      @endforeach
    </table>
  </div>
</div>

{{-- モーダル部分 --}}
<div id="modal" class="detail">
  <div class="detail-content">
    <button id="closeModal" class="detail__button--close">&times;</button>
    <table class="detail-table">
      <tr class="detail-table__row">
          <th class="detail-table__header">お名前</th>
          <td class="detail-table__data" id="modal-name"></td>
      </tr>
      <tr class="detail-table__row">
          <th class="detail-table__header">性別</th>
          <td class="detail-table__data" id="modal-gender"></td>
      </tr>
      <tr class="detail-table__row">
          <th class="detail-table__header">メールアドレス</th>
          <td class="detail-table__data" id="modal-email"></td>
      </tr>
      <tr class="detail-table__row">
          <th class="detail-table__header">電話番号</th>
          <td class="detail-table__data" id="modal-tel"></td>
      </tr>
      <tr class="detail-table__row">
          <th class="detail-table__header">住所</th>
          <td class="detail-table__data" id="modal-address"></td>
      </tr>
      <tr class="detail-table__row">
          <th class="detail-table__header">建物名</th>
          <td class="detail-table__data" id="modal-building"></td>
      </tr>
      <tr class="detail-table__row">
          <th class="detail-table__header">お問い合わせの種類</th>
          <td class="detail-table__data" id="modal-category"></td>
      </tr>
      <tr class="detail-table__row">
          <th class="detail-table__header">お問い合わせ内容</th>
          <td class="detail-table__data" id="modal-detail"></td>
      </tr>
    </table>

    {{-- 削除フォーム --}}
    <form id="deleteForm" method="POST" class="delete-form">
        @csrf
        @method('DELETE')
        <div class="delete-form__button">
            <input type="hidden" name="id" id="contactId">
            <button type="submit" class="delete-form__button--submit">削除</button>
        </div>
    </form>
  </div>
</div>


@endsection
