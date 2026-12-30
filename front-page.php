<?php get_header(); ?>

<?php get_template_part('template/calendar'); ?>

<div class="fv" id="home">
    <div class="fv__inner inner">
        <div class="fv__title">
            <h1 class="fv__title--main">碧</h1>
        </div>

        <div class="fv__catchphrase">思考を脱ぎ、静寂を纏う。</div>

        <button id="js-open-modal-sp" class="fv__reservation--button" aria-label="予約する">予約する</button>
    </div>
</div>

<div class="c-demo__banner">
    <div class="c-demo__banner--check">×</div>
    <div class="c-demo__banner--text">このサイトは実在しないサイトです<br>実際に予約などは行えません</div>
</div>
<style>
    main {
        position: relative;
    }

    .c-demo__banner {
        position: fixed;
        bottom: 3%;
        left: 0%;
        z-index: 9999;
        display: block;
        background: #1a2b3c;
        border: 0.5px solid #e0c097;
        color: #e0c097;
        font-size: 14px;
        text-align: center;
        padding: 5px 10px;
        max-width: 100%;
        width: fit-content;
        border-radius: 0px 5px 5px 5px;
    }

    .c-demo__banner--check {
        position: absolute;
        top: -20px;
        left: -0.5px;
        background: #1a2b3c;
        border: 0.5px solid #e0c097;
        font-size: 20px;
        width: 20px;
        height: 20px;
        text-align: center;
        align-items: center;
        display: flex;
        justify-content: center;
        cursor: pointer;
    }

    .c-demo__banner--text {
        -webkit-user-select: none;
        user-select: none;

    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const banner = document.querySelector('.c-demo__banner');
        const closeButton = document.querySelector('.c-demo__banner--check');

        closeButton.addEventListener('click', function() {
            banner.style.display = 'none';
        });
    });
</script>

<div class="introduction">
    <div class="introduction__inner inner">
        <div class="introduction__title fade-in fade-in-up">都会の喧騒を忘れる、特別な時間</div>

        <div class="introduction__texts  fade-in fade-in-up">
            <div class="introduction__text--top">
                <div class="introduction__text">
                    碧（AO）は、都心にありながら深い静寂に包まれた、大人のための隠れ家サウナです。
                </div>
            </div>
            <div class="introduction__text--bottom">
                <div class="introduction__text">
                    本格的なフィンランド式サウナと冷水浴、そして外気浴の三位一体で、<br class="br__pc">心身をリセットする究極の「ととのい」体験をお届けします。
                </div>
            </div>
        </div>
    </div>
</div>

<section class="about" id="about">
    <div class="about__inner inner">

        <h1 class="about__title fade-in fade-in-up">三つのこだわり</h1>


        <div class="about__cards">

            <div class="about__card">
                <div class="about__card--image fade-in fade-in-left"><img src="<?php echo get_template_directory_uri(); ?>/img/about-01.svg" alt="ロウ流の画像"></div>
                <div class="about__card--texts fade-in fade-in-right">
                    <div class="about__card--number">01</div>
                    <div class="about__card--title">本格フィンランド式サウナ</div>
                    <div class="about__card--text">セルフロウリュで蒸気を自在にコントロール。80〜90°Cの温度で深い発汗を促し、心身のデトックスを実現します。</div>
                </div>
            </div>

            <div class="about__card">
                <div class="about__card--image fade-in fade-in-right"><img src="<?php echo get_template_directory_uri(); ?>/img/about-02.svg" alt="水風呂の画像"></div>
                <div class="about__card--texts fade-in fade-in-left">
                    <div class="about__card--number">02</div>
                    <div class="about__card--title">シングル（10℃未満）の強冷水風呂</div>
                    <div class="about__card--text">熱したカラダを一気に冷やす、10℃未満の冷水浴。血管の拡張と収縮により、最高の「ととのい」へと導きます。</div>
                </div>
            </div>

            <div class="about__card">
                <div class="about__card--image fade-in fade-in-left"><img src="<?php echo get_template_directory_uri(); ?>/img/about-03.svg" alt="外気欲が可能なテラスの画像"></div>
                <div class="about__card--texts fade-in fade-in-right">
                    <div class="about__card--number">03</div>
                    <div class="about__card--title">プライベートテラスでの外気浴</div>
                    <div class="about__card--text">緑に囲まれた専用テラスで、外気を感じながらゆったりと休息。都会にいながら自然との一体感を味わえます。</div>
                </div>
            </div>

        </div>

    </div>
</section>

<section class="service" id="service">
    <div class="service__inner inner">
        <h1 class="service__title fade-in fade-in-up">施設・サービス</h1>

        <div class="service__cards">

            <div class="service__card fade-in fade-in-up">
                <div class="service__card--image"><img src="<?php echo get_template_directory_uri(); ?>/img/service-01.svg" alt="アメニティーの画像"></div>

                <div class="service__card--texts">
                    <div class="service__card--number">1</div>
                    <div class="service__card--title">アメニティ完備</div>
                    <div class="service__card--text">タオル、バスローブ、基礎化粧品など、手ぶらでお越しいただけます。</div>
                </div>
            </div>


            <div class="service__card fade-in fade-in-up">
                <div class="service__card--image"><img src="<?php echo get_template_directory_uri(); ?>/img/service-02.svg" alt="ラウンジの画像"></div>

                <div class="service__card--texts">
                    <div class="service__card--number">2</div>
                    <div class="service__card--title">ラウンジ</div>
                    <div class="service__card--text">サウナ後はゆったりとしたラウンジで、ドリンクを楽しみながらお寛ぎください。</div>
                </div>
            </div>


            <div class="service__card fade-in fade-in-up">
                <div class="service__card--image"><img src="<?php echo get_template_directory_uri(); ?>/img/service-03.svg" alt="コワーキングスペースの画像"></div>

                <div class="service__card--texts">
                    <div class="service__card--number">3</div>
                    <div class="service__card--title">コワーキングスペース</div>
                    <div class="service__card--text">Wi-Fi完備のワークスペースで、リフレッシュ後の仕事も可能です。</div>
                </div>

            </div>

        </div>

        <div class="service__about">
            <div class="service__about--title fade-in fade-in-up">その他のサービス</div>

            <ul class="service__about--lists fade-in fade-in-up">
                <li class="service__about--list">無料Wi-Fi完備</li>
                <li class="service__about--list">ドリンクバー</li>
                <li class="service__about--list">ロッカー完備</li>
                <li class="service__about--list">シャワールーム</li>
            </ul>
        </div>

    </div>
</section>

<section class="plan" id="plan">
    <div class="plan__inner inner">
        <h1 class="plan__title fade-in fade-in-up">料金プラン</h1>

        <div class="plan__cards">

            <div class="plan__card fade-in fade-in-up">
                <div class="plan__card--time">60分</div>
                <div class="plan__card--money">¥8,000</div>

                <ul class="plan__card--lists">
                    <li class="plan__card--list">サウナ</li>
                    <li class="plan__card--list">冷水浴</li>
                    <li class="plan__card--list">外気浴</li>
                    <li class="plan__card--list">ドリンク1杯</li>
                </ul>
                <button aria-label="予約する" id="js-open-modal-sp" class="plan__card--contact">予約する</button>

            </div>

            <div class="plan__card--best fade-in fade-in-up">
                <div class="plan__card--time--best">90分</div>
                <div class="plan__card--money--best">¥11,000</div>

                <ul class="plan__card--lists">
                    <li class="plan__card--list--best">サウナ</li>
                    <li class="plan__card--list--best">冷水浴</li>
                    <li class="plan__card--list--best">外気浴</li>
                    <li class="plan__card--list--best">ドリンク2杯</li>
                    <li class="plan__card--list--best">アメニティ</li>
                </ul>

                <button aria-label="予約する" id="js-open-modal-sp" class="plan__card--contact--best">予約する</button>

            </div>

            <div class="plan__card fade-in fade-in-up">
                <div class="plan__card--time">120分</div>
                <div class="plan__card--money">¥15,000</div>

                <ul class="plan__card--lists">
                    <li class="plan__card--list">サウナ</li>
                    <li class="plan__card--list">冷水浴</li>
                    <li class="plan__card--list">外気浴</li>
                    <li class="plan__card--list">ドリンク飲み放題</li>
                    <li class="plan__card--list">アメニティ</li>
                    <li class="plan__card--list">コワーキングスペース利用</li>
                </ul>

                <button aria-label="予約する" id="js-open-modal-sp" class="plan__card--contact">予約する</button>

            </div>

        </div>
    </div>
</section>

<section class="access" id="access">
    <div class="access__inner inner">
        <h1 class="access__title fade-in fade-in-up">アクセス</h1>
        <h2 class="access__sub--title fade-in fade-in-up">都心の喧騒から離れた、隠れ家のような空間</h2>

        <div class="access__contents">

            <div class="access__cards">

                <div class="access__card access__card--color fade-in fade-in-right">
                    <div class="access__card--img"><img src="<?php echo get_template_directory_uri(); ?>/img/access-01.svg" alt=""></div>
                    <div class="access__card--texts">
                        <div class="access__card--title access__card--title--color">住所</div>
                        <div class="access__card--text">〒150-0001</div>
                        <div class="access__card--text">東京都渋谷区神宮前1-2-3</div>
                        <div class="access__card--text">碧ビル 5F</div>
                    </div>
                </div>

                <div class="access__card fade-in fade-in-right">
                    <div class="access__card--img"><img src="<?php echo get_template_directory_uri(); ?>/img/access-02.svg" alt=""></div>
                    <div class="access__card--texts">
                        <div class="access__card--title">営業時間</div>
                        <div class="access__card--text access__card--text--list">
                            <div class="access__card--text-day">平日</div>
                            <div class="access__card--text-date">12:00 - 23:00</div>
                        </div>
                        <div class="access__card--text access__card--text--list">
                            <div class="access__card--text-day">土日祝</div>
                            <div class="access__card--text-date">10:00 - 23:00</div>
                        </div>
                        <div class="access__card--text access__card--text--list">
                            <div class="access__card--text-day">定休日</div>
                            <div class="access__card--text-date access__card--text-date--color">毎週水曜日</div>
                        </div>
                    </div>
                </div>

                <div class="access__card access__card--row fade-in fade-in-right">
                    <div class="access__card-content">
                        <div class="access__card--img"><img src="<?php echo get_template_directory_uri(); ?>/img/access-03.svg" alt=""></div>
                        <div class="access__card--texts">
                            <div class="access__card--title">電話番号</div>
                            <div class="access__card--text">03-1234-5678</div>
                        </div>
                    </div>
                    <div class="access__card-content">
                        <div class="access__card--img"><img src="<?php echo get_template_directory_uri(); ?>/img/access-04.svg" alt=""></div>
                        <div class="access__card--texts">
                            <div class="access__card--title">メール</div>
                            <div class="access__card--text">info@ao-sauna.jp</div>
                        </div>
                    </div>
                </div>

                <div class="access__card--comment fade-in fade-in-right">
                    <div class="access__card--comment-text">※ 当日のご予約はお電話にてお問い合わせください</div>
                    <div class="access__card--comment-text">※ 施設の入口は5階エレベーターホールとなります</div>
                </div>

            </div>

            <div class="access__google-map">
                <iframe title="Googleマップ（店舗所在地）" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3240.831769147448!2d139.76448647636184!3d35.6811441299777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188bfbd89f700b%3A0x277c49ba34ed38!2z5p2x5Lqs6aeF!5e0!3m2!1sja!2sjp!4v1770193894394!5m2!1sja!2sjp" width="580" height="580" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                <div class="access__google-map--access fade-in fade-in-left">
                    <div class="access__google-map--access-title">交通アクセス</div>
                    <ul class="access__google-map--access-lists">
                        <li class="access__google-map--access-list">JR山手線「原宿駅」表参道口より徒歩5分</li>
                        <li class="access__google-map--access-list">東京メトロ千代田線・副都心線「明治神宮前駅」5番出口より徒歩3分</li>
                        <li class="access__google-map--access-list">提携駐車場あり（2時間無料）</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>