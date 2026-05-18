<?php get_header(); ?>
<main>
    <div class="main-visual">
        <section class="mv">
            <div class="mv__bg"></div>
            <div class="new-inner">
                <div class="mv__img"></div>
            </div>
        </section>

        <section id="needs" class="section needs">
            <img class="needs-bg" src="<?php echo get_template_directory_uri(); ?>/assets/images/bg04.png" alt="">
            <div class="new-inner">
                <h3 class="center">福岡市の建設企業の皆さん、こんなお悩みありませんか？</h3>
                <div class="needs-items">
                    <div class="needs-item">安全管理を徹底したい</div>
                    <div class="needs-item">写真管理を効率化したい</div>
                    <div class="needs-item">受発注業務を効率化したい</div>
                    <div class="needs-item">施工管理を効率化したい</div>
                    <div class="needs-item">現場人材を獲得したい</div>
                    <div class="needs-item">社内情報の管理を効率化したい</div>
                </div>
            </div>
        </section>
        <section class="program" id="program">
            <div class="program__container">
                <h3 class="center">スタートアップ企業との<span class="break">協業マッチングで解決を図る</span><br><span class="break">支援プログラムを</span>今年も開催します！</h3>
                <p class="program__container__text">福岡市の地場建設企業等とスタートアップ企業<span class="break">との協業マッチングを通じ、</span><br>
                    地場建設企業等における業務負担の軽減や作業<span class="break">の効率化等を図ることで、</span><br>
                    生産性向上に繋げるとともに、スタートアップ企業の事業領域の拡大等の成長促進を図ります。
                </p>
                <p class="program__program__title">プログラム内容</p>
                <ul>
                    <li>
                        <a href="<?php echo home_url('/#new-event1'); ?>">
                            <div class="program__container__box">
                                <p class="title">Matching Event</p>
                                <div style="position: relative; z-index: 1;">
                                    <p class="date">2025年 <span>6月26日(木)</span></p>
                                </div>
                                <div class="add-space01">
                                    <p class="category">第3回</p>
                                    <p class="name">協業マッチングイベント<br><span class="name-b">「建設DX」</span></p>
                                </div>
                                <p class="detail">詳細を見る<img src="<?php echo get_template_directory_uri(); ?>/assets/images/link-white.png?<?php echo date('YmdH'); ?>" alt=""></p>
                            </div>
                        </a>
                    </li>
                    <li id="program-au">
                        <div class="program__container__box">
                            <p class="title">Discussion</p>
                            <div style="position: relative; z-index: 1;">
                                <p class="date">2025年 <span>9月30日(火)</span></p>
                            </div>
                            <div class="add-space02">
                                <p class="name-b">現場見学会</p>
                                <p class="name-s">※現場見学会の機会に合わせて意見交換を行います</p>
                            </div>
                            <p class="detail">終了しました</p>
                        </div>
                    </li>
                    <li id="program-04">
                        <a href="<?php echo home_url('/#new-event2'); ?>">
                            <div class="program__container__box">
                                <p class="title">Matching Event</p>
                                <div style="position: relative; z-index: 1;">
                                    <p class="date">2025年 <span>11月28日(金)</span></p>
                                </div>
                                <div>
                                    <p class="category">第4回</p>
                                    <p class="name">協業マッチングイベント<br><span class="name-b">「建設DX」</span></p>
                                    <p class="name-s">※建設DXの機会に合わせて<br>意見交換を行います</p>
                                </div>
                                <p class="detail">詳細を見る<img src="<?php echo get_template_directory_uri(); ?>/assets/images/link-white.png?<?php echo date('YmdH'); ?>" alt=""></p>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        <section id="news" class="section news">
            <img class="news-bg" src="<?php echo get_template_directory_uri(); ?>/assets/images/bg05.png" alt="">
            <div class="new-inner">
                <div class="new-sec-title">
                    <h2 class="center">お知らせ</h2>
                </div>
                <ul class="news-lists">

                    <?php
                    $newarrival = get_posts(array(
                        'posts_per_page' => 3, // 表示件数指定
                    ));

                    if ($newarrival):
                    ?>

                        <?php
                        foreach ($newarrival as $post):
                            setup_postdata($newarrival);
                        ?>
                            <li><a href="<?php the_permalink(); ?>">
                                    <p class="news-lists__date"><?php the_time('Y.n.j') ?></p>
                                    <p class="news-lists__title"><?php the_title(); ?></p>
                                </a></li>

                        <?php endforeach; ?>

                    <?php else: ?>
                        <p>記事がありません</p>

                    <?php
                    endif;
                    wp_reset_postdata();
                    ?>

                </ul>
                <a class="news__archive-btn" href="<?php echo home_url('/news'); ?>">
                    <p>お知らせ一覧を見る</p><img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow-right.png?<?php echo date('YmdH'); ?>" alt="">
                </a>
            </div>
        </section>

        <section class="section new-seminar-event event" id="new-event2">
            <div class="new-sec-title">
                <h2 class="center">プログラム</h2>
            </div>
            <img class="event-bg" src="<?php echo get_template_directory_uri(); ?>/assets/images/bg06.png" alt="">
            <div class="new-inner">
                <!-- 第4回協業マッチング -->
                <div class="new-seminar-event__wrapper mb_86">
                    <div class="new-seminar-event__content">
                        <p class="event-title">Matching Event</p>
                        <div class="new-seminar-event__content__thema__title">
                            <p class="new-seminar-event__content__thema">第4回&ensp;<br class="pc-none">協業マッチングイベント<br>「建設DX」</p>
                        </div>
                        <div class="new-seminar-event__content__flex mb_86">
                            <img class="new-seminar-event__content__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_img-02.png?<?php echo date('YmdH'); ?>" alt="">
                            <h3>
                                地場建設企業とスタートアップ企業との連携に向けた機会創出を目的としたマッチングイベント「建設DX」。<br>
                                今回は、建設DXで生まれた協業事例の発表やmirai@実証事業に取り組む企業の発表、パネルディスカッション等を実施します。
                            </h3>
                        </div>
                    </div>
                    <!-- プログラム内容 -->
                    <div class="program-section">
                        <!-- タイムスケジュール -->
                        <div class="new-seminar-event__content__wrapper mb_86">
                            <div class="new-seminar-event__content__left">
                            <p class="new-seminar-event__content__item">タイムスケジュール</p>
                            <ul class="new-seminar-event__content__program">
                                <li><span class="new-seminar-event__content__time">14:00</span>
                                    <p>開会挨拶</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">14:05</span>
                                    <p>事業概要説明</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">14:20</span>
                                    <p>建設分野におけるmirai@公民共働事業の紹介</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">14:50</span>
                                    <p>福岡市建設企業とスタートアップ企業等との協業マッチング事例<br>
                                        1. 九洲日東株式会社<br>　ビーインベンター株式会社<br>
                                        2. 株式会社近代プラント<br>　KEYes株式会社
                                    </p>
                                </li>
                                <li><span class="new-seminar-event__content__time">15:20</span>
                                    <p>写真撮影</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">15:40</span>
                                    <p>休憩</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">15:55</span>
                                    <p>福岡市建設企業とスタートアップ企業等との協業マッチング事例<br>
                                        3. 岩本工業株式会社<br>　<span class="long-company-name">クモノスコーポレーション</span>株式会社<br>
                                        4. 有限会社アセント<br>　<span class="long-company-name">ガデリウス・インダストリー</span>株式会社
                                    </p>
                                </li>
                                <li><span class="new-seminar-event__content__time">16:25</span>
                                    <p>パネルディスカッション</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">16:55</span>
                                    <p>建設分野における補助金等の紹介</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">17:05</span>
                                <p>福岡市の中小企業支援制度の紹介</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">17:15</span>
                                <p>閉会</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">17:20</span>
                                <p>「GROWTH I」 3階に移動</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">17:30</span>
                                <p>意見交換会・交流</p>
                                </li>
                            </ul>
                            </div>
                            <div class="new-seminar-event__content__right">
                            <div>
                                <p class="new-seminar-event__content__item">開催日</p>
                                <p class="new-seminar-event__content__year">2025年</p>
                                <p class="new-seminar-event__content__date">11月28日(金)</p>
                                <p class="new-seminar-event__content__times">14:00-17:20</p>
                            </div>
                            <div>
                                <p class="new-seminar-event__content__item">実施方法</p>
                                <p class="new-seminar-event__content__online">オフライン＋オンライン（zoom）</p>
                            </div>
                            <div>
                                <p class="new-seminar-event__content__item">会場</p>
                                <p class="new-seminar-event__content__place">Fukuoka Growth Next<br>
                                1Fイベントスペース<br><span>福岡市中央区大名2-6-11</span></p>
                                <a class="new-seminar-event__content__gmap" href="https://maps.app.goo.gl/PXzT8Cz7hREid7CQA" target="_blank" rel="noopener noreferrer">マップを見る<img src="<?php echo get_template_directory_uri(); ?>/assets/images/link-external-white.png?<?php echo date('YmdH'); ?>" alt=""></a>
                            </div>
                            </div>
                        </div>
                        <!-- speaker -->
                        <div class="new-seminar-event__content__speaker">
                            <p class="new-seminar-event__content__speaker__title">登壇企業等</p>
                            <p class="new-seminar-event__description">福岡市建設企業とスタートアップ企業等との協業マッチング事例</p>
                            <!-- 建設企業 -->
                            <p class="new-seminar-event__content__speaker__subtitle"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_icon1.png" alt="">福岡市建設企業</p>
                            <ul class="new-seminar-event__speaker mb_86">
                                <li class="js-modal-open" data-target="modal11">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-1.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>九洲日東株式会社<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open" data-target="modal12">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-2.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社近代プラント<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open" data-target="modal13">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-3.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>岩本工業株式会社<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open" data-target="modal14">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-4.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>有限会社アセント<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                            </ul>
                            <!-- スタートアップ企業 -->
                            <p class="new-seminar-event__content__speaker__subtitle"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_icon2.png" alt="">スタートアップ企業等</p>
                            <ul class="new-seminar-event__speaker mb_86">
                                <li class="js-modal-open2" data-target="startup-modal11">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-1.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>ビーインベンター<br>株式会社</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open2" data-target="startup-modal12">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-2.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>KEYes株式会社<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open2" data-target="startup-modal13">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-3.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>クモノスコーポ<br>レーション株式会社</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open2" data-target="startup-modal14">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-4.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>ガデリウス・<br>インダストリー株式会社</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- 参加申込ボタン -->
                    <div class="event-application-btn-wrapper">
                        <a href="https://forms.office.com/pages/responsepage.aspx?id=8UXaNizdH02vE1q-RrmZIStbsTKAFiJIn92bOKYKA-xUNlUxR1FON0JROVVLMzZKM0ZCTExUTzJINC4u&fbclid=IwY2xjawNdF-JleHRuA2FlbQIxMABicmlkETFUSXRUUWpRdHFsenhlREQ4AR464w3mixHcKg9kJ9tzI2OuvXuCycYfti5Zl0MVILDCIkC4rQaLMIbtdtSQkA_aem_gfk486gWjD0c0da3O6cV7Q&route=shorturl" class="event-application-btn" target="_blank" rel="noopener noreferrer">
                            <p>参加申込はこちら</p>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/link-white.png?<?php echo date('YmdH'); ?>" alt="">
                        </a>
                    </div>
                    
                </div>
                <!-- 第3回協業マッチング -->
                <div class="new-seminar-event__wrapper" id="new-event1">
                    <div class="program-end-message">
                        <p>こちらのプログラムは終了しました</p>
                    </div>
                    <div class="new-seminar-event__content">
                        <p class="event-title">Matching Event</p>
                        <div class="new-seminar-event__content__thema__title">
                            <p class="new-seminar-event__content__thema">第3回&ensp;<br class="pc-none">協業マッチングイベント<br>「建設DX」</p>
                        </div>
                        <div class="new-seminar-event__content__flex mb_86">
                            <img class="new-seminar-event__content__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_img-02.png?<?php echo date('YmdH'); ?>" alt="">
                            <h3>地場建設企業とスタートアップ企業との連携により、地場企業が抱える課題を解決し、企業の生産性向上を目指すことを目的としたマッチングイベント「建設DX」。同イベントでは、地場建設企業及びスタートアップ企業等によるプレゼンを実施し、協業マッチングの機会を創出します。</h3>
                        </div>
                    </div>
                    <!-- アーカイブ動画エリア -->
                    <div class="archive-video-section">
                        <h3 class="archive-video-title">アーカイブ動画</h3>
                        <p class="archive-video-description">各登壇企業の登場時間は動画の概要欄からご確認ください。</p>

                        <div class="archive-video-grid">
                            <div class="archive-video-card">
                                <div class="archive-video-thumb">
                                    <iframe class="video" src="https://www.youtube.com/embed/ITe7Ws8W-mc" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <ul class="archive-video-time">
                                    <li><span class="time">00:00</span><span class="label">基調講演</span></li>
                                    <li><span class="time">21:06</span><span class="label">事業説明</span></li>
                                </ul>
                            </div>

                            <div class="archive-video-card">
                                <div class="archive-video-thumb">
                                    <iframe class="video" src="https://www.youtube.com/embed/aoIj7VH5PTE" title="建設企業の説明" frameborder="0" allowfullscreen></iframe>
                                </div>
                                <ul class="archive-video-time">
                                    <li><span class="time">00:00</span><span class="label">岩本工業株式会社 & <span class="archive-text-break-01">九電ドローンサービス株式会社</span></span></li>
                                    <li><span class="time">17:19</span><span class="label">株式会社福岡日野組</span></li>
                                    <li><span class="time">30:10</span><span class="label">株式会社小田島組</span></li>
                                    <li><span class="time">38:22</span><span class="label">株式会社福山コンサルタント</span></li>
                                </ul>
                            </div>

                            <div class="archive-video-card">
                                <div class="archive-video-thumb">
                                    <iframe class="video" src="https://www.youtube.com/embed/jyyN3fgEVIU" title="スタートアップ企業の発表" frameborder="0" allowfullscreen></iframe>
                                </div>
                                <ul class="archive-video-time">
                                    <li><span class="time">00:00</span><span class="label">株式会社Fusic & <span class="archive-text-break-02">株式会社ソラコム</span></span></li>
                                    <li><span class="time">11:41</span><span class="label">SORABITO株式会社</span></li>
                                    <li><span class="time">25:58</span><span class="label">株式会社ルクレ</span></li>
                                    <li><span class="time">36:14</span><span class="label">株式会社Stayway</span></li>
                                </ul>
                            </div>

                            <div class="archive-video-card">
                                <div class="archive-video-thumb">
                                    <iframe class="video" src="https://www.youtube.com/embed/4tUXzqzdPLU" title="福岡市による支援制度" frameborder="0" allowfullscreen></iframe>
                                </div>
                                <ul class="archive-video-time">
                                    <li><span class="time">00:00</span><span class="label">令和7年度のデジタル化支援について</span></li>
                                    <li><span class="time">07:12</span><span class="label">人材の確保・<span class="archive-text-break-02">定着を支援する制度について</span></span></li>
                                </ul>
                            </div>

                        </div>
                    </div>
                    <!-- 2025年度 -->
                    <div class="event__2025__box">
                        <button class="open-past-event-modal detail-2025-btn" data-year="2025">
                            詳細を見る
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="section related">
            <div class="past__event__container">
                <div class="new-sec-title past-event-title">
                    <h2 class="center">過去のイベント</h2>
                </div>
                <!-- 2024年度 -->
                <div class="past__event__box">
                    <h3 class="past__event__title BeVietnamPro">2024年度開催</h3>
                    <button class="open-past-event-modal detail-btn" data-year="2024">
                        詳細を見る
                    </button>
                </div>
            </div>
        </section>
    </div>
    <!-- speaker(建設企業）_モーダルここから -->
    <!-- 九洲日東株式会社 -->
    <div id="modal11" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-1.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">九洲日東株式会社</p>
                <p>福岡県福岡市中央区長浜1丁目3-4 綾杉ビル北天神 7階</p>
                <p><a href="https://www.kyusyunitto.com/" target="_blank" rel="noopener noreferrer">https://www.kyusyunitto.com/</a></p>
            </div>
            <div>
                <p>杭工事、山留工事、硬質地盤掘削工事等の基礎工事に携わる。様々な企業との協業マッチングへ取り組み、今後現場の安全管理や熱中症対策の効率化を見据える。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 株式会社近代プラント -->
    <div id="modal12" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-2.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社近代プラント</p>
                <p>福岡県福岡市東区松島4-13-15</p>
                <p><a href="https://www.kindai-plant.com/" target="_blank" rel="noopener noreferrer">https://www.kindai-plant.com/</a></p>
            </div>
            <div>
                <p>下水処理場や下水汚泥資源化施設の維持管理等に携わる。キーズロックサービスの活用により、施設の施錠管理の効率化に取り組む。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 岩本工業株式会社 -->
    <div id="modal13" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-3.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">岩本工業株式会社</p>
                <p>福岡県福岡市西区愛宕2丁目19-37</p>
                <p><a href="https://iwamoto-g.co.jp/" target="_blank" rel="noopener noreferrer">https://iwamoto-g.co.jp/</a></p>
            </div>
            <div>
                <p>福岡市の土木建設会社。土木工事全般のほか、舗装や水道、下水道工事を行う。測量におけるドローン技術の活用や地中レーダーの活用等、効率化に向けて積極的に取り組む。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    </div>
    <!-- 有限会社アセント -->
    <div id="modal14" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo3-4.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">有限会社アセント</p>
                <p>福岡県福岡市博多区金の隈1丁目16-4</p>
                <p><a href="https://www.ascent-fukuoka.com/" target="_blank" rel="noopener noreferrer">https://www.ascent-fukuoka.com/</a></p>
            </div>
            <div>
                <p>福岡市の土木会社。一般土木工事から特殊土木工事まで幅広く対応し、特に地盤改良や推進工事などの高度な技術を要する現場でも実績を重ねている。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- speaker(建設企業）_モーダルここまで -->

    <!-- speaker(スタートアップ企業）_モーダルここから -->
    <!-- ビーインベンター株式会社 -->
    <div id="startup-modal11" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-1.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">ビーインベンター株式会社</p>
                <p>福岡県福岡市中央区大名2-6-11 </p>
                <p><a href="https://www.beeinventor.com/" target="_blank" rel="noopener noreferrer">https://www.beeinventor.com/</a></p>
            </div>
            <div>
                <p>スマートヘルメットを活用し、現場作業員の位置情報や体調の計測が可能。センサーを重機に設置することで、人と重機の接触事故防止も可能。</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- KEYes株式会社 -->
    <div id="startup-modal12" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-2.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">KEYes株式会社</p>
                <p>福岡県福岡市中央区赤坂1丁目10-26 重松第5ビル</p>
                <p><a href="https://www.keyes.info/" target="_blank" rel="noopener noreferrer">https://www.keyes.info/</a></p>
            </div>
            <div>
                <p>スマート南京錠を使ったキーズロックサービスの製造・販売を行う。スマートフォンで南京錠による施錠・開錠の操作を可能にし、鍵の管理を不要に。</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- クモノスコーポレーション株式会社 -->
    <div id="startup-modal13" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-3.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">クモノスコーポレーション株式会社</p>
                <p>大阪府箕面市船場東2-1-15</p>
                <p><a href="https://ec.kumonos.co.jp/" target="_blank" rel="noopener noreferrer">https://ec.kumonos.co.jp/</a></p>
            </div>
            <div>
                <p>1995年創業の建設コンサルタント企業。3Dレーザースキャナを活用した精密な計測技術を駆使し、社会インフラのデジタル化と遠隔点検を推進。</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- ガデリウス・インダストリー株式会社 -->
    <div id="startup-modal14" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo4-4.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">ガデリウス・インダストリー株式会社</p>
                <p>東京都港区赤坂7-1-1 青山安田ビル4F</p>
                <p><a href="https://www.gadelius.com/" target="_blank" rel="noopener noreferrer">https://www.gadelius.com/</a></p>
            </div>
            <div>
                <p>高品質な産業機器の販売を行う。建設機械では、地中レーダー、遠隔施工・解体ロボット、昇降式足場など様々な製品を展開。</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- speaker(スタートアップ企業）_モーダルここまで -->
</main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
//モーダル1(登壇者_企業)
$(function () {
    $('.js-modal-open').each(function () {
        $(this).on('click', function () {
            var target = $(this).data('target');
            var modal = document.getElementById(target);
            $(modal).fadeIn();
            $('.modal-header').css('display', 'none');
            return false;
        });
    });
    $('.js-modal-close').on('click', function () {
        $('.js-modal').fadeOut();
        $('.modal-header').css('display', 'flex');
        return false;
    });
});
//モーダル2(登壇者_スタートアップ)
$(function () {
    $('.js-modal-open2').each(function () {
        $(this).on('click', function () {
            var target = $(this).data('target');
            var modal = document.getElementById(target);
            $(modal).fadeIn();
            $('.modal-header').css('display', 'none');
            return false;
        });
    });
    $('.js-modal-close2').on('click', function () {
        $('.js-modal2').fadeOut();
        $('.modal-header').css('display', 'flex');
        return false;
    });
});
</script>
<?php get_footer(); ?>