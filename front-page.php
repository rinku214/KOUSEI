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
                <a href="#" class="p-front-fv__made-to-order-button">オーダーメイドを始める</a>
                <a href="#" class="p-front-fv__products-button">商品一覧を見る</a>
            </div>
            <div class="p-front-fv__scroll">SCROLL</div>
        </div>
    </section>

    <section class="p-front-about">
        <div class="p-front-about__inner inner">

            <div class="p-front-about__content">
                <h2 class="p-front-about__title">鋼誠の哲学</h2>
                <h3 class="p-front-about__text">鋼誠は、一本一本の包丁に魂を込めて鍛え上げる職人工房です。 素材選びから鍛造、研ぎまで、すべての工程を熟練の職人が手作業で行います。</h3>
                <h3 class="p-front-about__text">使い手の手に馴染み、何十年もの時を共にする道具。 それが私たちの目指す包丁です。</h3>
                <a href="#" class="p-front-about__button">
                    匠の技を見る
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.16589 9.99829H15.8305" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9.99817 4.16602L15.8305 9.99831L9.99817 15.8306" stroke="#F5F5F5" stroke-width="1.66637" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>

            <div class="p-front-about__img"><img src="<?php echo get_template_directory_uri() ?>/public/assets/img/front-about-image.png" alt="バールを作る画像"></div>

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

                        // カスタムフィールドの取得
                        $img_url        = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/public/assets/img/no-image.png';
                        $copperMaterial = get_field('card-copper-material');
                        $price          = get_field('card-price');
                        $explanation    = get_field('card-explanation');
                        $swordLength    = get_field('card-sword-length');
                        $weight         = get_field('card-weight');
                ?>

                        <div class="p-front-recommendation__card">
                            <div class="p-front-recommendation__image">
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>の画像">
                                <?php if ($price): ?>
                                    <div class="p-front-recommendation__price">¥<?php echo esc_html(number_format((float)$price)); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="p-front-recommendation__textbox">
                                <div class="p-front-recommendation__textbox-title"><?php the_title(); ?></div>
                                <div class="p-front-recommendation__textbox-title-sub"><?php echo esc_html($copperMaterial); ?></div>

                                <div class="p-front-recommendation__text"><?php echo esc_html($explanation); ?></div>

                                <div class="p-front-recommendation__bottoms">
                                    <div class="p-front-recommendation__swordLength">
                                        <div class="p-front-recommendation__swordLength-title p-front-recommendation__bottoms-title">刃渡り</div>
                                        <div class="p-front-recommendation__swordLength-text p-front-recommendation__bottoms-text"><?php echo esc_html($swordLength); ?></div>
                                    </div>
                                    <div class="p-front-recommendation__weight">
                                        <div class="p-front-recommendation__weight-title p-front-recommendation__bottoms-title">重量</div>
                                        <div class="p-front-recommendation__weight-text p-front-recommendation__bottoms-text"><?php echo esc_html($weight); ?></div>
                                    </div>
                                    <div class="p-front-recommendation__copperMaterial">
                                        <div class="p-front-recommendation__copperMaterial-title p-front-recommendation__bottoms-title">鋼材</div>
                                        <div class="p-front-recommendation__copperMaterial-text p-front-recommendation__bottoms-text"><?php echo esc_html($copperMaterial); ?></div>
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

            <a href="#" class="p-front-recommendation__allProducts-button">
                すべての商品を見る
            </a>
        </div>
    </section>
</main>



<?php get_footer(); ?>