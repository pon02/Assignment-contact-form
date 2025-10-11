<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContactsExport implements FromCollection, WithHeadings
{
    protected $contacts;

    public function __construct($contacts)
    {
        $this->contacts = $contacts;
    }

    public function collection()
    {
        return $this->contacts->map(function($contact) {
            return [
                'ID' => $contact->id,
                '名前' => $contact->last_name . ' ' . $contact->first_name,
                '性別' => $contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他'),
                'メール' => $contact->email,
                '電話番号' => $contact->tel,
                '住所' => $contact->address,
                '建物名' => $contact->building,
                'お問い合わせ種類' => $contact->category ? $contact->category->content : '-',
                'お問い合わせ内容' => $contact->detail,
                '作成日' => $contact->created_at->format('Y-m-d H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            '名前',
            '性別',
            'メール',
            '電話番号',
            '住所',
            '建物名',
            'お問い合わせ種類',
            'お問い合わせ内容',
            '作成日',
        ];
    }
}
