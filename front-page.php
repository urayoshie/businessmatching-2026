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
                <p class="program__container__text">福岡市の地場建設企業等とスタートアップ企業<span class="break">との協業マッチングを通じ、</span><br>
                    地場建設企業等における業務負担の軽減や作業<span class="break">の効率化等を図ることで、</span><br>
                    生産性向上に繋げるとともに、スタートアップ企業の事業領域の拡大等の成長促進を図ります。
                </p>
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

        <section class="section new-seminar-event event" id="new-event3">
            <div class="new-sec-title">
                <h2 class="center">イベント</h2>
            </div>
            <img class="event-bg" src="<?php echo get_template_directory_uri(); ?>/assets/images/bg06.png" alt="">
            <div class="new-inner">
                <!-- 第5回協業マッチング -->
                <div class="new-seminar-event__wrapper_blue mb_86">
                    <div class="new-seminar-event__content">
                        <p class="event-title">Matching Event</p>
                        <div class="new-seminar-event__content__thema__title">
                            <p class="new-seminar-event__content__thema">第5回&ensp;<br class="pc-none">協業マッチングイベント<br>「建設DX」</p>
                            <hr class="new-seminar-event__content__thema__line">
                            <p class="new-seminar-event__content__thema__end">このイベントは終了しました</p>
                        </div>
                        <div class="new-seminar-event__content__flex mb_86">
                            <img class="new-seminar-event__content__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_img-02.png?<?php echo date('YmdH'); ?>" alt="">
                            <h3>
                                地場建設企業とスタートアップ企業との連携に向けた機会創出を目的としたマッチングイベント「建設DX」。<br>
                                今回は、建設現場で生まれた協業事例の発表やmirai@実証事業に取り組む企業の発表等を実施します。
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
                                    <p>開会挨拶・事業概要説明</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">14:20</span>
                                    <p>建設DX事例紹介<br>
                                        株式会社トプコンソキアポジショニングジャパン<br>
                                        株式会社クボタ建機ジャパン<br>
                                        株式会社白海<br>
                                        <span class="new-seminar-event__content__program__gap"></span>
                                        ソリューション紹介<br>
                                        株式会社現場サポート<br>
                                        株式会社助太刀<br>
                                        株式会社ブリッジワン                                       
                                    </p>
                                </li>
                                <li><span class="new-seminar-event__content__time">15:30</span>
                                    <p>写真撮影</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">15:35</span>
                                    <p>休憩</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">15:50</span>
                                    <p>mirai@（熱中症対策）の参加企業紹介</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">16:10</span>
                                    <p>中小企業支援制度紹介</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">16:20</span>
                                    <p>補助金に関する支援制度<br>
                                        有限責任監査法人トーマツ<br>
                                        株式会社Stayway
                                    </p>
                                </li>
                                <li><span class="new-seminar-event__content__time">16:30</span>
                                    <p>閉会</p>
                                </li>
                                <li><span class="new-seminar-event__content__time">17:00</span>
                                    <p>意見交換</p>
                                </li>
                            </ul>
                            </div>
                            <div class="new-seminar-event__content__right">
                            <div>
                                <p class="new-seminar-event__content__item">開催日</p>
                                <p class="new-seminar-event__content__year">2026年</p>
                                <p class="new-seminar-event__content__date">8月19日(水)</p>
                                <p class="new-seminar-event__content__times">14:00-16:30</p>
                                <hr class="new-seminar-event__content__times__line">
                                <p class="new-seminar-event__content__times__end">このイベントは終了しました</p>
                            </div>
                            <div>
                                <p class="new-seminar-event__content__item">実施方法</p>
                                <p class="new-seminar-event__content__online">現場＋オンライン（zoom）</p>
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
                            <p class="new-seminar-event__content__speaker__title seminar_title_2026">登壇企業等</p>
                            <!-- 建設企業 -->
                            <p class="new-seminar-event__content__speaker__subtitle"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_icon1.png" alt=""><span>建設DX事例・<br class="br-375">ソリューション紹介</span></p>
                            <ul class="new-seminar-event__speaker">
                                <li class="js-modal-open" data-target="modal15">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-1.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社トプコン<br>ソキアポジショニング<br>ジャパン</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open" data-target="modal16">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-2.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社クボタ建機<br>ジャパン<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open" data-target="modal17">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-3.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社白海<br>&nbsp;<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open" data-target="modal18">
                                    <!-- 本番はseminar_speaker_logo1-4.pngでは画像が反映されなかったため、/assets/images/seminar_speaker_logo1-5.png としている -->
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-4.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社現場サポート<br>&nbsp;<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                            </ul>
                            <!-- スタートアップ企業 -->
                            <!-- <p class="new-seminar-event__content__speaker__subtitle"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_icon2.png" alt="">登壇企業</p> -->
                            <ul class="new-seminar-event__speaker">
                                <!-- <li class="js-modal-open2" data-target="startup-modal15">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-1.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>準備中<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li> -->
                                <li class="js-modal-open2" data-target="startup-modal16">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-2.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社助太刀<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open2" data-target="startup-modal17">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-3.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社ブリッジワン<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                                <li class="js-modal-open2" data-target="startup-modal18">
                                    <img class="new-seminar-event__speaker__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-4.png?<?php echo date('YmdH'); ?>" alt="">
                                    <h4>株式会社Stayway<br>&nbsp;</h4>
                                    <p class="new-seminar-event__speaker__more">詳しく見る<img class="new-seminar-event__speaker__arrow" src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow_forward.png?<?php echo date('YmdH'); ?>" alt=""></p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- 参加申込ボタン -->
                    <!-- <div class="event-application-btn-wrapper">
                        <a href="https://forms.office.com/Pages/ResponsePage.aspx?id=8UXaNizdH02vE1q-RrmZIZdwUdZdpplJjc4rsmJeA_hUQU04T1dHVU5DRzFYRjczUEdFNTk3NUZWMy4u&fbclid=IwY2xjawSm0s5leHRuA2FlbQIxMABicmlkETFrWGZYSEprZXBvbm8yc2tmc3J0YwZhcHBfaWQQMjIyMDM5MTc4ODIwMDg5MgABHpBd1nXmBm9M4tE6a1haZSYsXPB6tSeWlJ7wwHOE2deg7skKwlsqZD0eia_G_aem_lwcUEtn8HdJZBrLafkgqrg" class="event-application-btn" target="_blank" rel="noopener noreferrer">
                            <p>参加申込はこちら</p>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/link-white.png?<?php echo date('YmdH'); ?>" alt="">
                        </a>
                    </div> -->
                    
                </div>
            </div>
        </section>

        <section class="section related">
            <div class="past__event__container">
                <div class="new-sec-title past-event-title" id="past-event">
                    <h2 class="center">過去のイベント</h2>
                </div>
                <div class="past__event__list">
                    <!-- 2024年度 -->
                    <div class="past__event__box">
                        <h3 class="past__event__title"><span class="BeVietnamProItalic">2024</span>年</h3>
                        <button class="open-past-event-modal detail-btn" data-year="2024">
                            詳細を見る
                        </button>
                    </div>
                    <!-- 2025年度 -->
                    <div class="past__event__box">
                        <h3 class="past__event__title"><span class="BeVietnamProItalic">2025</span>年</h3>
                        <button class="open-past-event-modal detail-btn" data-year="2025">
                            詳細を見る
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- 上段企業_モーダルここから -->
    <!-- 株式会社トプコンソキアポジショニングジャパン -->
    <div id="modal15" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-1.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社トプコンソキアポジショニングジャパン</p>
                <p>東京都板橋区蓮沼町75-1</p>
                <p><a href="https://www.topconpositioning.asia/jp/ja/" target="_blank" rel="noopener noreferrer">https://www.topconpositioning.asia/jp/ja/</a></p>
            </div>
            <div>
                <p>建設分野において測量機器や建機自動制御技術を提供し、DXで現場の生産性向上に貢献。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 株式会社クボタ建機ジャパン -->
    <div id="modal16" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-2.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社クボタ建機ジャパン</p>
                <p>兵庫県尼崎市浜1-1-1</p>
                <p><a href="https://kubotakenki.co.jp/" target="_blank" rel="noopener noreferrer">https://kubotakenki.co.jp/</a></p>
            </div>
            <div>
                <p>クボタグループの建設機械販売・整備に加え、最新技術の提案で国内外の現場を支える総合サービス企業。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <div id="modal17" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-3.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社白海</p>
                <p>福岡県北九州市若松区響町3-1-33</p>
                <a href="https://shirakai.jp/" target="_blank" rel="noopener noreferrer">https://shirakai.jp/</a>
            </div>
            <div>
                <p>北九州市若松区に本社を置く港湾建設業者。「スマート浚渫で海の未来を創造する」を理念に掲げ、ICT・DXを積極的に推進。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 株式会社現場サポート -->
    <div id="modal18" class="speaker__modal js-modal">
        <div class="speaker__modal__bg js-modal-close"></div>
        <div class="speaker__modal__content">
            <!-- 本番はseminar_speaker_logo1-4.pngでは画像が反映されなかったため、/assets/images/seminar_speaker_logo1-5.png としている -->
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo1-4.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社現場サポート</p>
                <p>鹿児島市武1丁目35-4</p>
                <p><a href="https://www.genbasupport.com/" target="_blank" rel="noopener noreferrer">https://www.genbasupport.com/</a></p>
            </div>
            <div>
                <p>建設業向けクラウドサービスを通じて、社内だけでなく協力会社も含めた円滑な情報共有と連携を支援。</p>
            </div>
            <a class="js-modal-close speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 上段企業_モーダル_モーダルここまで -->

    <!-- 下段段企業_モーダル_モーダルここから -->
    <!-- 準備中 -->
    <!-- <div id="startup-modal15" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-1.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">準備中</p>
                <p>XXX</p>
                <p><a href="#" target="_blank" rel="noopener noreferrer">XXX</a></p>
            </div>
            <div>
                <p>XXX</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div> -->
    <!-- 株式会社助太刀 -->
    <div id="startup-modal16" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-2.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社助太刀</p>
                <p>東京都新宿区西新宿6丁目18番1号<br>住友不動産新宿セントラルパークタワー14階</p>
                <p><a href="https://suke-dachi.jp/" target="_blank" rel="noopener noreferrer">https://suke-dachi.jp/</a></p>
            </div>
            <div>
                <p>建設業界に特化し、協力会社確保や人材採用を支援するマッチングプラットフォームを運営。</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 株式会社ブリッジワン -->
    <div id="startup-modal17" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-3.png?<?php echo date('YmdH'); ?>" alt="">

            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社ブリッジワン</p>
                <p>東京都渋谷区恵比寿４丁目２０−３<br>ガーデンプレイスタワー 21階</p>
                <p><a href="https://bridge-one.co.jp/" target="_blank" rel="noopener noreferrer">https://bridge-one.co.jp/</a></p>
            </div>
            <div>
                <p>建設業に特化した人材紹介等の採用支援会社。人材紹介・採用ブランディング・外国人活用について幅広いご支援を展開。</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 株式会社Stayway -->
    <div id="startup-modal18" class="speaker__modal js-modal2">
        <div class="speaker__modal__bg js-modal-close2"></div>
        <div class="speaker__modal__content">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seminar_speaker_logo2-4.png?<?php echo date('YmdH'); ?>" alt="">
            <div class="speaker__modal__content__info">
                <p class="speaker__modal__content__company">株式会社Stayway</p>
                <p>福岡県福岡市中央区大名2丁目6−11 Fukuoka Growth Next</p>
                <p><a href="https://stayway.co.jp/" target="_blank" rel="noopener noreferrer">https://stayway.co.jp/</a></p>
            </div>
            <div>
                <p>補助金支援の効率化サービス「補助金クラウド」を運営。 補助金制度の検索や、申請書類作成補助も可能。</p>
            </div>
            <a class="js-modal-close2 speaker__modal__content__close" href="">
                <span>×</span>
            </a>
        </div>
    </div>
    <!-- 下段段企業_モーダル_モーダルここまで -->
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