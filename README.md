# 確認テスト＿お問い合わせフォーム
## 主な使用技術
* PHP 8.0.33
* JavaScript
* Laravel 8.83.8
* MySQL 8.0.43
* Docker
### 操作イメージ図
#### お問合せフォーム入力画面
<img src="img/お問合せフォーム入力画面.png" alt="お問合せフォーム入力画面" width=650>

#### お問合せフォーム確認画面
<img src="img/お問合せフォーム確認画面.png" alt="お問合せフォーム確認画面" width=650>

#### お問合せフォーム送信完了画面
<img src="img/Thanks画面.png" alt="お問合せフォーム送信完了画面" width=650>

#### お問合せフォーム管理者画面-ログイン画面
<img src="img/管理者ログイン画面.png" alt="お問合せフォーム管理者画面-ログイン画面" width=650>

#### お問合せフォーム管理者画面-アカウント登録画面
<img src="img/管理者アカウント登録画面.png" alt="お問合せフォーム管理者画面-アカウント登録画面" width=650>

#### お問合せフォーム管理者画面
<img src="img/管理者問い合わせ一覧画面.png" alt="お問合せフォーム入力画面" width=650>

#### お問合せフォーム管理者画面-詳細モーダル
<img src="img/管理者問い合わせ詳細モーダル.png" alt="お問合せフォーム入力画面" width=650>

### 検索結果エクスポート
<img src="img/csvエクスポート.png" alt="検索結果エクスポート" width=650>

## 設計書
### ER図
<img src="img/ER図.png" alt="ER図" width="50%">


## ローカルでの実行方法

### 必要条件

アプリケーションを実行する前に、以下のソフトウェアがインストールされていることを確認
- [PHP](https://www.php.net/)（推奨バージョン：7.4以上）
- [Composer](https://getcomposer.org/)（PHPの依存関係管理ツール）
- [MySQL](https://www.mysql.com/)
- [Git](https://git-scm.com/)（ソースコードのバージョン管理ツール）
- [Docker](https://www.docker.com/)（コンテナ化環境の管理ツール）

### インストール手順

#### 1. リポジトリをクローンする

```bash
git clone git@github.com:pon02/Assignment-contact-form.git
cd your-repository
```

#### 2. Composerを使用して、PHPの依存関係をインストール

```bash
composer install
```

#### 3. .env.exampleファイルを.envとしてコピー

```bash
cp .env.example .env
```

#### 4. アプリケーションキーの生成

```bash
php artisan key:generate
```

#### 5. データベースの設定
.envファイルを開き、データベース接続情報を設定します

#### 6.マイグレーションを実行

```bash
php artisan migrate
```

#### 7.ダミーデータの作成

```bash
php artisan db:seed
```

## URL
* 開発環境：http://localhost/
* phpMyAdmin： http://localhost:8080/

## 課題未実装箇所
* 管理者ログイン画面のメールアドレス形式に対するバリデーション  
→Fortifyの標準の認証Controllerを上書きして、ログイン時にメールアドレスの形式チェックを追加しようとしましたが、リクエストの型が異なるため、バリデーションが正しく適用されませんでした。具体的には、Fortifyが提供するLoginRequestの型と、私が追加したカスタムバリデーションの型が一致せず、リクエストが通らない問題が発生しています。

* お問合せフォーム確認画面から送信ボタンでDBへの登録＆修正ボタンで内容を保持したまま入力ホームへ戻る  
→お問合せフォームの確認画面から送信・修正ボタンを押すと、POSTリクエストが意図しないリダイレクトによってGETリクエストに変わり、405エラーが発生してしまいます。リダイレクトの原因を特定しようとNginxの設定やSESSIONなどを確認しましたが、特定できませんでした。  
  
  ★★★こちら特定できたらプルリクエストで修正を出します★★★
