<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="高級なサウナ施設のサイトです。予約フォームやお店の説明が乗っていいます。日頃疲れている方やリフレッシュさせたい方などにおすすめの本格的なサウナ施設です。">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ja.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <title>碧 AO</title>

    <?php wp_head() ?>
</head>

<body>
    <header id="js-header-background-color" class="header">
        <div class="header-inner">
            <h1 class="header-logo">
                <a href="#home">碧<span class="header-logo_right">AO</span></a>
            </h1>
            <nav class="header-nav">
                <div class="header-nav-texts">
                    <a href="#home" class="header-nav-link">ホーム</a>
                    <a href="#about" class="header-nav-link">コンセプト</a>
                    <a href="#service" class="header-nav-link">施設紹介</a>
                    <a href="#plan" class="header-nav-link">料金</a>
                    <a href="#access" class="header-nav-link">アクセス</a>
                    <a href="javascript:void(0)" id="js-open-modal" class="header-nav-button">予約する</a>
                </div>
            </nav>

            <button aria-label="ドロワーを開く" id="js-drawer-icon" class="header-open drawer-icon">
                <span class="drawer-icon-bar"></span>
                <span class="drawer-icon-bar"></span>
                <span class="drawer-icon-bar"></span>
            </button>
        </div>
    </header>

    <div id="js-drawer-content" class="drawer-content">
        <nav class="drawer-content-menu">
            <div class="header-nav-texts">
                <a href="#home" class="drawer-content-link">ホーム</a>
                <a href="#about" class="drawer-content-link">コンセプト</a>
                <a href="#service" class="drawer-content-link">施設紹介</a>
                <a href="#plan" class="drawer-content-link">料金</a>
                <a href="#access" class="drawer-content-link">アクセス</a>
                <a href="javascript:void(0)" id="js-open-modal-sp" class="header-nav-button">予約する</a>
            </div>
        </nav>
    </div>

    <div id="reservation-modal" class="reservation-modal">
        <?php echo do_shortcode('[contact-form-7 id="あなたのフォームID" title="予約フォーム"]'); ?>
    </div>

    <a href="#" class="top-arrow">↑</a>