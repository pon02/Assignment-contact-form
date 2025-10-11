<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>FashionablyLate</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  <link rel="stylesheet" href="{{ asset('css/contacts/thanks.css') }}">
</head>
<body>
  <div class="thanks__wrapper">
    <div class="thanks__background-text">thank you</div>
    <div class="thanks__content">
      <h2 class="thanks__heading">お問い合わせありがとうございました</h2>
      <div class="home__button">
        <a href="{{ route('contacts.index') }}" class="home__button--link">HOME</a>
      </div>
    </div>
  </div>
</body>
</html>
