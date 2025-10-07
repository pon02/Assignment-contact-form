<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;
use App\Models\Category;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // カテゴリIDを取得
        $categoryIds = Category::pluck('id')->toArray();
        $categoryId = $this->faker->randomElement($categoryIds);

        // カテゴリごとに detail を振り分け
        $details = [
            1 => '２週間前に注文した商品がまだ届きません。状況の確認をお願いできますか？',
            2 => 'サイズを間違えて注文してしまいました。交換は可能でしょうか？',
            3 => '届いた商品が破損していました。ご対応をお願いします。',
            4 => '昨年販売されていたにゃんこ社の猫用こたつについて、今年も入荷されるか確認いただくことは可能でしょうか。',
            5 => 'アカウント情報の変更をしたいのですが、どこから手続きを行えば良いでしょうか。',
        ];

        // 性別をランダムで決定（1:男性, 2:女性, 3:その他）
        $gender = $this->faker->numberBetween(1, 3);

        // 性別に応じた名（first_name）サンプル
        $maleFirstNames = ['太郎','次郎','三太','四郎','吾郎','六太','七郎'];
        $femaleFirstNames = ['あい','ゆい','さくら','なな','はな','さくら','ひかり'];
        $otherFirstNames = ['光','凪','玲','凛','悠','楓','葵'];

        $firstName = match($gender) {
            1 => $this->faker->randomElement($maleFirstNames),
            2 => $this->faker->randomElement($femaleFirstNames),
            default => $this->faker->randomElement($otherFirstNames),
        };

        return [
            'category_id' => $categoryId,
            'first_name' => $firstName,
            'last_name' => $this->faker->lastName,
            'gender' => $gender,
            'email' => $this->faker->lexify('??????') . '@example.com',
            'tel' => $this->faker->numerify('090-####-####'),
            'address' => $this->faker->streetAddress,
            'building' => $this->faker->secondaryAddress,
            'detail' => $details[$categoryId],
        ];
    }
}