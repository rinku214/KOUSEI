<?php get_header(); ?>

<main>

    <section class="p-products-fv c-image-fv">
        <div class="c-image-fv__inner inner">
            <div class="c-image-fv__title">
                <div class="c-image-fv__title-tagEn">PRODUCTS</div>

                <h1 class="c-image-fv__title-main">商品一覧</h1>

                <div class="c-image-fv__sub-title">
                    <h2 class="c-image-fv__sub-text">用途に合わせた包丁を、豊富なラインナップからお選びいただけます。</h2>
                    <h2 class="c-image-fv__sub-text">すべて職人による手作り。</h2>
                </div>
            </div>
        </div>
    </section>

    <section class="p-products-SelectionGuide">
        <div class="p-products-SelectionGuide__inner inner">

            <div class="p-products-SelectionGuide__title">
                <h2 class="p-products-SelectionGuide__title-main">包丁の選び方ガイド</h2>
                <h3 class="p-products-SelectionGuide__title-sub">用途や経験に合わせて、最適な包丁をお選びください。<br>ご不明な点がございましたら、お気軽にお問い合わせください。</h3>
            </div>

            <div class="p-products-SelectionGuide__cards">

                <div class="p-products-SelectionGuide__card">
                    <div class="p-products-SelectionGuide__card-number">1</div>
                    <div class="p-products-SelectionGuide__card-title">初めての方へ</div>
                    <div class="p-products-SelectionGuide__card-text">三徳包丁がおすすめです。肉・魚・野菜すべてに対応する万能包丁です。</div>
                </div>

                <div class="p-products-SelectionGuide__card">
                    <div class="p-products-SelectionGuide__card-number">2</div>
                    <div class="p-products-SelectionGuide__card-title">プロの方へ</div>
                    <div class="p-products-SelectionGuide__card-text">牛刀包丁と柳刃包丁の組み合わせが基本です。用途に応じて選びましょう。</div>
                </div>

                <div class="p-products-SelectionGuide__card">
                    <div class="p-products-SelectionGuide__card-number">3</div>
                    <div class="p-products-SelectionGuide__card-title">鋼材の選び方</div>
                    <div class="p-products-SelectionGuide__card-text">炭素鋼（青紙・白紙）は切れ味重視、VG-10は錆びにくさ重視です。</div>
                </div>

            </div>

        </div>
    </section>

    <section class="p-products">
        <div class="p-products__inner inner">

            <!-- フィルター -->
            <div class="p-products__filter">

                <!-- 種類フィルター -->
                <div class="p-products__filter-kinds">
                    <div class="p-products__filter-kinds-title">種類</div>
                    <div class="p-products__filter-kinds-buttons">
                        <button class="p-products__filter-kinds-button is-active" data-filter="all">すべて</button>
                        <?php
                        // 全投稿のタイトルを重複なしで取得
                        $title_query = new WP_Query(array(
                            'post_type'      => 'post',
                            'posts_per_page' => -1,
                            'fields'         => 'ids', // IDだけ取得（軽量化）
                        ));
                        $titles = array();
                        foreach ($title_query->posts as $id) {
                            $t = get_the_title($id);
                            if (!in_array($t, $titles)) {
                                $titles[] = $t;
                            }
                        }
                        foreach ($titles as $t) : ?>
                            <button class="p-products__filter-kinds-button" data-filter-title="<?php echo esc_attr($t); ?>">
                                <?php echo esc_html($t); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 鋼材フィルター -->
                <div class="p-products__filter-CopperMaterial">
                    <div class="p-products__filter-CopperMaterial-title">鋼材</div>
                    <div class="p-products__filter-CopperMaterial-buttons">
                        <button class="p-products__filter-CopperMaterial-button is-active" data-filter="all">すべての鋼材</button>
                        <?php
                        $materials = get_terms('material');
                        if (!is_wp_error($materials)) :
                            foreach ($materials as $mat) : ?>
                                <button class="p-products__filter-CopperMaterial-button" data-filter=".mat-<?php echo $mat->slug; ?>">
                                    <?php echo $mat->name; ?>
                                </button>
                        <?php endforeach;
                        endif; ?>
                    </div>
                </div>

            </div>
            <!-- /フィルター -->

            <!-- 件数表示 -->
            <div class="p-products__NumberOfProducts"></div>

            <!-- 商品一覧 -->
            <div class="p-products__cards js-filter-container">
                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => -1,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                );
                $product_query = new WP_Query($args);

                if ($product_query->have_posts()) :
                    while ($product_query->have_posts()) : $product_query->the_post();

                        // カテゴリークラスを生成
                        $cat_class = '';
                        foreach (get_the_category() as $c) {
                            $cat_class .= ' cat-' . $c->slug;
                        }

                        // 鋼材タクソノミークラスを生成
                        $mat_class = '';
                        $mats = get_the_terms(get_the_ID(), 'material');
                        if ($mats && !is_wp_error($mats)) {
                            foreach ($mats as $m) {
                                $mat_class .= ' mat-' . $m->slug;
                            }
                        }

                        // ACFフィールドを取得
                        $title  = get_the_title();
                        $text   = get_field('card-explanation');
                        $length = get_field('card-sword-length');
                        $weight = get_field('card-weight');
                        $price  = get_field('card-price');
                ?>

                        <div class="p-products__card js-filter-item <?php echo trim($cat_class . $mat_class); ?>">

                            <div class="p-products__card-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/public/assets/img/no-image.webp" alt="No Image"  width="500px" height="500px">
                                <?php endif; ?>
                            </div>

                            <div class="p-products__card-textbox">

                                <div class="p-products__card-title">
                                    <?php echo esc_html($title); ?>
                                </div>

                                <div class="p-products__card-title-sub">
                                    <?php if ($mats && !is_wp_error($mats)) : ?>
                                        <div class="p-products__card-material">
                                            <?php foreach ($mats as $m) : ?>
                                                <span><?php echo esc_html($m->name); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="p-products__card-text">
                                    <?php echo nl2br(esc_html($text)); ?>
                                </div>

                                <div class="p-products__card-detail">
                                    <div class="p-products__card-SwordLength">刃渡り: <?php echo esc_html($length); ?>mm</div>
                                    <div class="p-products__card-weight">重量: <?php echo esc_html($weight); ?>g</div>
                                </div>

                                <div class="p-products__card-bottom">
                                    <div class="p-products__card-price">
                                        ¥<?php echo number_format((float)$price); ?>
                                    </div>

                                    <?php
                                    $post_id      = get_the_ID();
                                    $name         = get_the_title();
                                    $price        = get_field('card-price'); // ACFフィールド名に合わせて変更
                                    $thumbnail    = get_the_post_thumbnail_url($post_id, 'medium') ?: '';

                                    $material_terms = get_the_terms($post_id, 'material'); // ここが functions.php のタクソノミー名と一致
                                    $material_name  = (!empty($material_terms) && !is_wp_error($material_terms))
                                        ? $material_terms[0]->name
                                        : '';
                                    ?>

                                    <button class="p-products__card-cart js-add-to-cart"
                                        data-cart-id="<?php echo esc_attr($post_id); ?>"
                                        data-cart-name="<?php echo esc_attr($name); ?>"
                                        data-cart-price="<?php echo esc_attr($price); ?>"
                                        data-cart-thumbnail="<?php echo esc_attr($thumbnail); ?>"
                                        data-cart-copper="<?php echo esc_attr($material_name); ?>">

                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.99969 21.9993C8.55198 21.9993 8.99969 21.5516 8.99969 20.9993C8.99969 20.447 8.55198 19.9993 7.99969 19.9993C7.44741 19.9993 6.99969 20.447 6.99969 20.9993C6.99969 21.5516 7.44741 21.9993 7.99969 21.9993Z" stroke="#F5F5F5" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M18.9993 21.9993C19.5516 21.9993 19.9993 21.5516 19.9993 20.9993C19.9993 20.447 19.5516 19.9993 18.9993 19.9993C18.447 19.9993 17.9993 20.447 17.9993 20.9993C17.9993 21.5516 18.447 21.9993 18.9993 21.9993Z" stroke="#F5F5F5" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M2.04999 2.05005H4.04999L6.70999 14.47C6.80757 14.9249 7.06066 15.3315 7.4257 15.6199C7.79074 15.9083 8.24489 16.0604 8.70999 16.05H18.49C18.9452 16.0493 19.3865 15.8933 19.741 15.6079C20.0956 15.3224 20.3421 14.9246 20.44 14.48L22.09 7.05005H5.11999" stroke="#F5F5F5" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        カートへ
                                    </button>
                                </div>

                            </div>

                        </div>

                    <?php endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p>商品が見つかりませんでした。</p>
                <?php endif; ?>
            </div>
            <!-- /商品一覧 -->

        </div>
    </section>

</main>

<?php get_footer(); ?>