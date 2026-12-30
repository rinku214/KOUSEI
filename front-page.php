<?php get_header(); ?>

<main>
    <section class="p-front-fv">
        <div class="p-front-fv__inner inner">
            <div class="p-front-fv__title">
                <h1 class="p-front-fv__title-main">一生を添い遂げる</h1>
                <h1 class="p-front-fv__title-sub"><span class="p-front-fv__title-sub--color">一振り</span>の相棒</h1>
            </div>
            <div class="p-front-fv__sub-title">
                <h2 class="p-front-fv__sub-text">鋼に誠を尽くし、使い手に寄り添う。</h2>
                <h2 class="p-front-fv__sub-text">研ぎ澄まされた切れ味と、受け継がれる技。</h2>
            </div>
            <div class="p-front-fv__buttons">
                <a href="<?php echo home_url('made-to-order'); ?>" class="p-front-fv__made-to-order-button">オーダーメイドを始める</a>
                <a href="<?php echo home_url('products'); ?>" class="p-front-fv__products-button">商品一覧を見る</a>
            </div>
            <div class="p-front-fv__scroll">SCROLL</div>
        </div>
    </section>

    <div class="c-demo__banner">
        <div class="c-demo__banner--check">×</div>
        <div class="c-demo__banner--text">このサイトは実在しないサイトです<br>実際に注文などは行えません</div>
    </div>
    <style>
        main {
            position: relative;
        }

        .c-demo__banner {
            position: fixed;
            bottom: 3%;
            right: 0%;
            z-index: 9999;
            display: block;
            background: #1a1a1a;
            border: 1px solid #b0b0b04d;
            color: #fff;
            font-size: 14px;
            text-align: center;
            padding: 5px 10px;
            max-width: 100%;
            width: fit-content;
            border-radius: 5px 0px 5px 5px;
        }

        .c-demo__banner--check {
            position: absolute;
            top: -20px;
            right: -1px;
            background: #1a1a1a;
            border: 1px solid #b0b0b04d;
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

    <section class="p-front-about">
        <div class="p-front-about__inner inner">

            <div class="p-front-about__content">
                <h2 class="p-front-about__title">鋼誠の哲学</h2>
                <h3 class="p-front-about__text">鋼誠は、一本一本の包丁に魂を込めて鍛え上げる職人工房です。 素材選びから鍛造、研ぎまで、すべての工程を熟練の職人が手作業で行います。</h3>
                <h3 class="p-front-about__text">使い手の手に馴染み、何十年もの時を共にする道具。 それが私たちの目指す包丁です。</h3>
                <a href="<?php echo home_url('craftsmanship'); ?>" class="p-front-about__button">
                    匠の技を見る
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.16589 9.99829H15.8305" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9.99817 4.16602L15.8305 9.99831L9.99817 15.8306" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>

            <div class="p-front-about__img"><img src="<?php echo get_template_directory_uri() ?>/public/assets/img/front-about-image.webp" alt="バールを作る画像" width="500px" height="500px"></div>

        </div>
    </section>

    <section class="p-front-recommendation">
        <div class="p-front-recommendation__inner inner">

            <div class="p-front-recommendation__title">
                <h2 class="p-front-recommendation__title-main">おすすめの包丁</h2>
                <h3 class="p-front-recommendation__title-sub">用途や経験に合わせて、最適な一本をお選びください</h3>
            </div>

            <div class="p-front-recommendation__cards">
                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                    'category_name'  => 'featured',
                );
                $all_posts_query = new WP_Query($args);

                if ($all_posts_query->have_posts()) :
                    // PHPでのソートが必要な場合はここで行う
                    $all_posts = $all_posts_query->posts;
                    usort($all_posts, function ($a, $b) {
                        $a_featured = has_category('featured', $a->ID);
                        $b_featured = has_category('featured', $b->ID);
                        if ($a_featured && !$b_featured) return -1;
                        if (!$a_featured && $b_featured) return 1;
                        return strtotime($b->post_date) - strtotime($a->post_date);
                    });

                    global $post;
                    foreach ($all_posts as $post) : setup_postdata($post);

                        // 鋼材タクソノミークラスを生成
                        $mat_class = '';
                        $mats = get_the_terms(get_the_ID(), 'material');
                        if ($mats && !is_wp_error($mats)) {
                            foreach ($mats as $m) {
                                $mat_class .= ' mat-' . $m->slug;
                            }
                        }

                        // カスタムフィールドの取得
                        $img_url        = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/public/assets/img/no-image.png';
                        $price          = get_field('card-price');
                        $explanation    = get_field('card-explanation');
                        $swordLength    = get_field('card-sword-length');
                        $weight         = get_field('card-weight');
                ?>

                        <div class="p-front-recommendation__card">
                            <div class="p-front-recommendation__image">
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>の画像" width="500px" height="500px">
                                <?php if ($price): ?>
                                    <div class="p-front-recommendation__price">¥<?php echo esc_html(number_format((float)$price)); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="p-front-recommendation__textbox">
                                <div class="p-front-recommendation__textbox-title"><?php the_title(); ?></div>
                                <div class="p-front-recommendation__textbox-title-sub">
                                    <?php if ($mats && !is_wp_error($mats)) : ?>
                                        <div class="p-products__card-material">
                                            <?php foreach ($mats as $m) : ?>
                                                <span><?php echo esc_html($m->name); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="p-front-recommendation__text"><?php echo esc_html($explanation); ?></div>

                                <div class="p-front-recommendation__bottoms">
                                    <div class="p-front-recommendation__swordLength">
                                        <div class="p-front-recommendation__swordLength-title p-front-recommendation__bottoms-title">刃渡り</div>
                                        <div class="p-front-recommendation__swordLength-text p-front-recommendation__bottoms-text"><?php echo esc_html($swordLength); ?>mm</div>
                                    </div>
                                    <div class="p-front-recommendation__weight">
                                        <div class="p-front-recommendation__weight-title p-front-recommendation__bottoms-title">重量</div>
                                        <div class="p-front-recommendation__weight-text p-front-recommendation__bottoms-text"><?php echo esc_html($weight); ?>g</div>
                                    </div>
                                    <div class="p-front-recommendation__copperMaterial">
                                        <div class="p-front-recommendation__copperMaterial-title p-front-recommendation__bottoms-title">鋼材</div>
                                        <div class="p-front-recommendation__copperMaterial-text p-front-recommendation__bottoms-text">
                                            <?php if ($mats && !is_wp_error($mats)) : ?>
                                                <div class="p-products__card-material">
                                                    <?php foreach ($mats as $m) : ?>
                                                        <span><?php echo esc_html($m->name); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach;
                    wp_reset_postdata(); ?>
                <?php else : ?>
                    <p>商品が登録されていません</p>
                <?php endif; ?>
            </div>

            <a href="<?php echo home_url('products'); ?>" class="p-front-recommendation__allProducts-button">
                すべての商品を見る

                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.16589 9.99829H15.8305" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9.99817 4.16602L15.8305 9.99831L9.99817 15.8306" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </section>

    <section class="p-front-service">
        <div class="p-front-service__inner inner">

            <div class="p-front-service__contents">

                <div class="p-front-service__content">
                    <h1 class="p-front-service__content-title">名入れ刻印サービス</h1>
                    <h2 class="p-front-service__content-title-sub">大切な方への贈り物や、自分だけの特別な一本に。</h2>
                    <h2 class="p-front-service__content-title-sub">職人が一文字一文字、心を込めて刻印いたします。</h2>

                    <div class="p-front-service__content-cards">

                        <div class="p-front-service__content-card">
                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.0523 15.0348L19.8194 24.9794C19.8392 25.0965 19.8227 25.2169 19.7723 25.3244C19.7218 25.4319 19.6397 25.5214 19.537 25.581C19.4343 25.6406 19.3158 25.6674 19.1974 25.6579C19.0791 25.6484 18.9664 25.6029 18.8746 25.5276L14.6989 22.3935C14.4973 22.2429 14.2524 22.1615 14.0008 22.1615C13.7492 22.1615 13.5043 22.2429 13.3027 22.3935L9.12006 25.5264C9.02829 25.6016 8.91579 25.647 8.79755 25.6565C8.67932 25.6661 8.56098 25.6394 8.45833 25.5799C8.35567 25.5205 8.27359 25.4312 8.22302 25.3239C8.17244 25.2166 8.15579 25.0964 8.17529 24.9794L9.9412 15.0348" stroke="#5D4037" stroke-width="2.33278" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.9966 16.3295C17.8617 16.3295 20.995 13.1962 20.995 9.33114C20.995 5.46606 17.8617 2.33279 13.9966 2.33279C10.1316 2.33279 6.99829 5.46606 6.99829 9.33114C6.99829 13.1962 10.1316 16.3295 13.9966 16.3295Z" stroke="#5D4037" stroke-width="2.33278" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="p-front-service__content-texts">
                                <div class="p-front-service__content-text-title">職人による手彫り</div>
                                <div class="p-front-service__content-text">熟練職人が一文字一文字丁寧に刻印します</div>
                            </div>
                        </div>

                        <div class="p-front-service__content-card">
                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.21447 23.3278C11.4406 24.4698 14.0014 24.7791 16.4355 24.2C18.8695 23.6209 21.0167 22.1915 22.49 20.1694C23.9634 18.1473 24.6661 15.6655 24.4715 13.1711C24.2769 10.6767 23.1978 8.33383 21.4287 6.56467C19.6595 4.79552 17.3167 3.71641 14.8223 3.52182C12.3279 3.32722 9.84603 4.02993 7.82392 5.50332C5.8018 6.9767 4.37242 9.12387 3.79334 11.5579C3.21427 13.9919 3.52358 16.5527 4.66554 18.7789L2.33276 25.6606L9.21447 23.3278Z" stroke="#5D4037" stroke-width="2.33278" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="p-front-service__content-texts">
                                <div class="p-front-service__content-text-title">自由なメッセージ</div>
                                <div class="p-front-service__content-text">お名前やメッセージを最大5文字まで刻印可能</div>
                            </div>
                        </div>

                        <div class="p-front-service__content-card">
                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.9967 25.6606C20.4385 25.6606 25.6606 20.4385 25.6606 13.9967C25.6606 7.55489 20.4385 2.33278 13.9967 2.33278C7.55487 2.33278 2.33276 7.55489 2.33276 13.9967C2.33276 20.4385 7.55487 25.6606 13.9967 25.6606Z" stroke="#5D4037" stroke-width="2.33278" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.9967 6.99834V13.9967L18.6623 16.3295" stroke="#5D4037" stroke-width="2.33278" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="p-front-service__content-texts">
                                <div class="p-front-service__content-text-title">永久保証</div>
                                <div class="p-front-service__content-text">刻印部分の品質を永久保証いたします</div>
                            </div>
                        </div>

                    </div>

                    <div class="p-front-service__precautions-text">
                        <p>※ 刻印位置（刀身・柄）、フォント、色をお選びいただけます</p>
                        <p>※ 追加料金なしで承ります</p>
                    </div>

                    <a href="<?php echo home_url('made-to-order'); ?>" class="p-front-service__made-to-order-button">
                        オーダーメイドページで詳しく見る
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.16589 9.99829H15.8305" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.99817 4.16602L15.8305 9.99831L9.99817 15.8306" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>

                </div>

                <div class="p-front-service__images">
                    <div class="p-front-service__knife-image">
                        <div class="p-front-service__image">
                            <img src="<?php echo get_template_directory_uri() ?>/public/assets/img/knife-image.webp" alt="サンプル包丁" width="500px" height="500px">
                            <span class="p-front-service__image-text js-engraving-preview"></span>
                        </div>
                    </div>
                    <form>
                        <input placeholder="刻印する名前を入力 (5文字まで)" type="text" class="p-front-service__image-engraving js-engraving-input">
                    </form>
                </div>

            </div>

        </div>
    </section>

    <section class="p-front-news">
        <div class="p-front-news__inner inner">
            <h1 class="p-front-news__title">お知らせ</h1>

            <div class="p-front-news__contents">
                <?php
                $args = array(
                    'post_type'      => 'news',
                    'posts_per_page' => 4,
                );
                $news_query = new WP_Query($args);
                ?>

                <?php if ($news_query->have_posts()) : ?>
                    <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>

                        <?php
                        $terms = get_the_terms(get_the_ID(), 'News_category');

                        $term_name = '未分類';
                        $term_slug = 'default';

                        if ($terms && !is_wp_error($terms)) {
                            $term_name = $terms[0]->name;
                            $term_slug = $terms[0]->slug;
                        }
                        ?>

                        <a target="_blank" href="<?php the_permalink(); ?>" class="p-front-news__content">
                            <div class="p-front-news__content-head">
                                <div class="p-front-news__content-tag is-<?php echo esc_attr($term_slug); ?>">
                                    <?php echo esc_html($term_name); ?>
                                </div>
                                <div class="p-front-news__content-data"><?php echo get_the_date('Y.m.d'); ?></div>
                            </div>

                            <div class="p-front-news__content-title"><?php the_title(); ?></div>
                        </a>

                    <?php endwhile;
                    wp_reset_postdata(); ?>
                <?php else : ?>
                    <p>現在お知らせはありません。</p>
                <?php endif; ?>
            </div>

            <a href="#" class="p-front-news__allBtn">
                過去のお知らせを見る
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.16589 9.99829H15.8305" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9.99817 4.16602L15.8305 9.99831L9.99817 15.8306" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </section>

    <section class="p-front-store-info">
        <div class="p-front-store-info__inner inner">
            <div class="p-front-store-info__contents">

                <div class="p-front-store-info__image">
                    <img src="<?php echo get_template_directory_uri() ?>/public/assets/img/kose-image.webp" alt="鋼誠店舗画像" width="500px" height="500px">
                </div>

                <div class="p-front-store-info__content">
                    <h1 class="p-front-store-info__content-title">店舗情報</h1>

                    <div class="p-front-store-info__content-texts">
                        <div class="p-front-store-info__content-location">
                            <div class="p-front-store-info__content-text-title">所在地</div>
                            <div class="p-front-store-info__content-text">〒100-0001</div>
                            <div class="p-front-store-info__content-text">東京都千代田区千代田1-1</div>
                            <div class="p-front-store-info__content-text">鋼誠ビル 1F</div>
                        </div>

                        <div class="p-front-store-info__content-openingTime">
                            <div class="p-front-store-info__content-text-title">営業時間</div>
                            <div class="p-front-store-info__content-text">平日・土曜: 10:00 - 18:00</div>
                            <div class="p-front-store-info__content-text">日曜・祝日: 11:00 - 17:00</div>
                            <div class="p-front-store-info__content-text">定休日: 水曜日</div>
                        </div>

                        <div class="p-front-store-info__content-access">
                            <div class="p-front-store-info__content-text-title">アクセス</div>
                            <div class="p-front-store-info__content-text">JR東京駅 徒歩5分</div>
                            <div class="p-front-store-info__content-text">地下鉄千代田線 二重橋前駅 徒歩3分</div>
                            <div class="p-front-store-info__content-text">駐車場: 提携パーキングあり（1時間無料）</div>
                        </div>

                        <div class="p-front-store-info__content-contact">
                            <div class="p-front-store-info__content-text-title">お問い合わせ</div>
                            <div class="p-front-store-info__content-text">TEL: 03-1234-5678</div>
                            <div class="p-front-store-info__content-text">Email: info@kosei-knives.jp</div>
                            <div class="p-front-store-info__content-text">※ 工房見学は事前予約制です</div>
                        </div>

                    </div>

                    <a href="<?php echo home_url('store-access'); ?>" class="p-front-store-info__accessBtn">
                        詳しいアクセス情報を見る
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.16589 9.99829H15.8305" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.99817 4.16602L15.8305 9.99831L9.99817 15.8306" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>

                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>