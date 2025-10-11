@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/show.css') }}">
@endsection

@section('content')
<div class="detail">
    <div class="detail__content">
        <a href="{{ url('/admin') }}" class="detail__button--close">&times;</a>
        <div class="detail__body">
            <table class="detail-table">
                <tr class="detail-table__row">
                    <th class="detail-table__header">お名前</th>
                    <td class="detail-table__data">{{ $contact->last_name. "　" . $contact->first_name }}</td>
                </tr>
                <tr class="detail-table__row">
                    <th class="detail-table__header">性別</th>
                    <td class="detail-table__data">
                        @if($contact->gender == 1)
                        男性
                        @elseif($contact->gender == 2)
                        女性
                        @else
                        その他
                        @endif
                    </td>
                </tr>
                <tr class="detail-table__row">
                    <th class="detail-table__header">メールアドレス</th>
                    <td class="detail-table__data">{{ $contact->email }}</td>
                </tr>
                <tr class="detail-table__row">
                    <th class="detail-table__header">電話番号</th>
                    <td class="detail-table__data">{{ $contact->tel }}</td>
                </tr>
                <tr class="detail-table__row">
                    <th class="detail-table__header">住所</th>
                    <td class="detail-table__data">{{ $contact->address }}</td>
                </tr>
                <tr class="detail-table__row">
                    <th class="detail-table__header">建物名</th>
                    <td class="detail-table__data">{{ $contact->building }}</td>
                </tr>
                <tr class="detail-table__row">
                    <th class="detail-table__header">お問い合わせの種類</th>
                    <td class="detail-table__data">{{ $contact->category->content ?? '-' }}</td>
                </tr>
                <tr class="detail-table__row">
                    <th class="detail-table__header">お問い合わせ内容：</th>
                    <td class="detail-table__data">{{ $contact->detail }}</td>
                </tr>
            </table>
        </div>

        <form action="/contacts/delete" method="POST" class="delete-form">
            @csrf
            @method('DELETE')
            <div class="delete-form__button">
                <input type="hidden" name="id" value="{{ $contact['id'] }}">
                <button type="submit" class="delete-form__button--submit">削除</button>
            </div>
        </form>
    </div>
</div>
@endsection