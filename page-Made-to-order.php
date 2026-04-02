<?php get_header(); ?>

<main>

    <section class="p-MadeToOrder">
        <div class="p-MadeToOrder__inner inner">

            <div class="p-MadeToOrder__title">
                <h1 class="p-MadeToOrder__title-main">オーダーメイド</h1>
                <h2 class="p-MadeToOrder__title-sub">あなただけの一本を。刻印から素材まで、細部までこだわったカスタマイズが可能です。</h2>
            </div>

            <div class="p-MadeToOrder__contents">

                <div class="p-MadeToOrder__preview">
                    <h1 class="p-MadeToOrder__preview-title">3Dプレビュー</h1>

                    <div class="p-MadeToOrder__preview-contents">

                        <div id="js-viewer-trigger"></div>

                        <div class="p-MadeToOrder__viewer-wrapper" style="min-height: 400px;">
                            <model-viewer class="p-MadeToOrder__preview-content" id="knife-viewer"
                                src="<?php echo get_template_directory_uri(); ?>/public/assets/models/knife.glb"
                                camera-controls
                                auto-rotate
                                shadow-intensity="1"
                                environment-image="legacy"
                                exposure="1.5">
                            </model-viewer>
                        </div>

                        <div class="p-MadeToOrder__preview-zoomUps">
                            <button class="p-MadeToOrder__preview-zoomUp p-MadeToOrder__preview-zoomUp--All">全体</button>
                            <button class="p-MadeToOrder__preview-zoomUp p-MadeToOrder__preview-zoomUp--Blade">刀身</button>
                            <button class="p-MadeToOrder__preview-zoomUp p-MadeToOrder__preview-zoomUp--Handle">柄</button>
                            <button class="p-MadeToOrder__preview-zoomUp p-MadeToOrder__preview-zoomUp--Engraving">刻印</button>
                        </div>

                        <div class="p-MadeToOrder__preview-specification">
                            <h2 class="p-MadeToOrder__specification--title">選択中の仕様</h2>

                            <div class="p-MadeToOrder__specifications">

                                <div class="p-MadeToOrder__specification">
                                    <div class="p-MadeToOrder__specification-title">刻印</div>
                                    <div class="p-MadeToOrder__specification-text p-MadeToOrder__specification-text--selected">未設定</div>
                                </div>

                                <div class="p-MadeToOrder__specification">
                                    <div class="p-MadeToOrder__specification-title">刻印色</div>
                                    <div class="p-MadeToOrder__specification-text p-MadeToOrder__specification-text--colorBox">未設定</div>
                                </div>

                                <div class="p-MadeToOrder__specification">
                                    <div class="p-MadeToOrder__specification-title">フォント</div>
                                    <div class="p-MadeToOrder__specification-text">未設定</div>
                                </div>

                                <div class="p-MadeToOrder__specification">
                                    <div class="p-MadeToOrder__specification-title">刻印位置</div>
                                    <div class="p-MadeToOrder__specification-text">未設定</div>
                                </div>

                                <div class="p-MadeToOrder__specification">
                                    <div class="p-MadeToOrder__specification-title">刀身仕上げ</div>
                                    <div class="p-MadeToOrder__specification-text">未設定</div>
                                </div>

                                <div class="p-MadeToOrder__specification">
                                    <div class="p-MadeToOrder__specification-title">柄の色</div>
                                    <div class="p-MadeToOrder__specification-text p-MadeToOrder__specification-text--colorBox">未設定</div>
                                </div>

                            </div>

                            <div class="p-MadeToOrder__specification-price">
                                <div class="p-MadeToOrder__specification-price-title">価格</div>
                                <div class="p-MadeToOrder__specification-price-value">¥50,000</div>
                            </div>

                            <?php
                            $post_id      = get_the_ID();
                            $name         = 'オーダーメイド包丁';
                            $price        = 50000;
                            $thumbnail    = get_the_post_thumbnail_url($post_id, 'medium') ?: '';
                            ?>

                            <button
                                class="p-MadeToOrder__specification-cartBtn"
                                data-cart-id="<?php echo esc_attr($post_id); ?>"
                                data-cart-name="<?php echo esc_attr($name); ?>"
                                data-cart-price="<?php echo esc_attr($price); ?>"
                                data-cart-thumbnail="<?php echo esc_attr($thumbnail); ?>">

                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.99969 21.9993C8.55198 21.9993 8.99969 21.5516 8.99969 20.9993C8.99969 20.447 8.55198 19.9993 7.99969 19.9993C7.44741 19.9993 6.99969 20.447 6.99969 20.9993C6.99969 21.5516 7.44741 21.9993 7.99969 21.9993Z" stroke="#F5F5F5" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M18.9993 21.9993C19.5516 21.9993 19.9993 21.5516 19.9993 20.9993C19.9993 20.447 19.5516 19.9993 18.9993 19.9993C18.447 19.9993 17.9993 20.447 17.9993 20.9993C17.9993 21.5516 18.447 21.9993 18.9993 21.9993Z" stroke="#F5F5F5" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M2.04999 2.05005H4.04999L6.70999 14.47C6.80757 14.9249 7.06066 15.3315 7.4257 15.6199C7.79074 15.9083 8.24489 16.0604 8.70999 16.05H18.49C18.9452 16.0493 19.3865 15.8933 19.741 15.6079C20.0956 15.3224 20.3421 14.9246 20.44 14.48L22.09 7.05005H5.11999" stroke="#F5F5F5" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                カートに追加</button>

                        </div>

                    </div>

                </div>

                <div class="p-MadeToOrder__options">

                    <div class="p-MadeToOrder__option p-MadeToOrder__option--engraving">
                        <div class="p-MadeToOrder__option-title">刻印内容</div>

                        <input class="p-MadeToOrder__option-text" type="text" placeholder="お名前やメッセージ (5文字まで)">
                        <div class="p-MadeToOrder__option-text-counter">0 / 5 文字</div>
                    </div>

                    <div class="p-MadeToOrder__option p-MadeToOrder__option--fonts">
                        <div class="p-MadeToOrder__option-title">フォント</div>

                        <div class="p-MadeToOrder__option-fonts">
                            <button class="p-MadeToOrder__option-font p-MadeToOrder__option-font--mincho" type="button">和文書体</button>
                            <button class="p-MadeToOrder__option-font p-MadeToOrder__option-font--georgia" type="button">欧文書体</button>
                        </div>
                    </div>

                    <div class="p-MadeToOrder__option p-MadeToOrder__option--color">
                        <div class="p-MadeToOrder__option-title">刻印の色</div>

                        <div class="p-MadeToOrder__option-colors">
                            <button class="p-MadeToOrder__option-color p-MadeToOrder__option-color--silver" type="button">シルバー</button>
                            <button class="p-MadeToOrder__option-color p-MadeToOrder__option-color--gold" type="button">ゴールド</button>
                            <button class="p-MadeToOrder__option-color p-MadeToOrder__option-color--black" type="button">ブラック</button>
                            <button class="p-MadeToOrder__option-color p-MadeToOrder__option-color--white" type="button">ホワイト</button>
                        </div>
                    </div>

                    <div class="p-MadeToOrder__option p-MadeToOrder__option--engravedPosition">
                        <div class="p-MadeToOrder__option-title">刻印位置</div>

                        <div class="p-MadeToOrder__option-positions">
                            <button class="p-MadeToOrder__option-position" type="button">刀身</button>
                            <button class="p-MadeToOrder__option-position" type="button">柄</button>
                        </div>
                    </div>

                    <div class="p-MadeToOrder__option p-MadeToOrder__option--finishing">
                        <div class="p-MadeToOrder__option-title">刀身の仕上げ</div>

                        <div class="p-MadeToOrder__option-finishings">
                            <button class="p-MadeToOrder__option-finishing" type="button" onclick="changePart('blade', 'Blade_Kurouti', this)">
                                <div class="p-MadeToOrder__option-finishing-title p-MadeToOrder__option-finishing-title--Kurouchi">黒打ち仕上げ</div>
                                <div class="p-MadeToOrder__option-finishing-text">鍛造の風合いを残した伝統的な仕上げ</div>
                            </button>

                            <button class="p-MadeToOrder__option-finishing" type="button" onclick="changePart('blade', 'Blade_Nashiji', this)">
                                <div class="p-MadeToOrder__option-finishing-title p-MadeToOrder__option-finishing-title--matte">梨地仕上げ</div>
                                <div class="p-MadeToOrder__option-finishing-text">梨の皮のような細かな凹凸の美しい仕上げ</div>
                            </button>

                            <button class="p-MadeToOrder__option-finishing" type="button" onclick="changePart('blade', 'Blade_Kyoumen', this)">
                                <div class="p-MadeToOrder__option-finishing-title p-MadeToOrder__option-finishing-title--mirror">鏡面仕上げ</div>
                                <div class="p-MadeToOrder__option-finishing-text">磨き上げた光沢のある仕上げ</div>
                            </button>
                        </div>
                    </div>

                    <div class="p-MadeToOrder__option p-MadeToOrder__option--material">
                        <div class="p-MadeToOrder__option-title">柄の色・素材</div>
                        <div class="p-MadeToOrder__option-title-sub">木材の種類によって色と質感が異なります</div>

                        <div class="p-MadeToOrder__option-materials">
                            <button class="p-MadeToOrder__option-material p-MadeToOrder__option-material--darkBlack" type="button" onclick="changePart('handle', 'Handle_Ebony', this)">黒檀（ダークブラック）</button>
                            <button class="p-MadeToOrder__option-material p-MadeToOrder__option-material--deepBrown" type="button" onclick="changePart('handle', 'Handle_Rosewood', this)">紫檀（ディープブラウン）</button>
                            <button class="p-MadeToOrder__option-material p-MadeToOrder__option-material--mediumBrown" type="button" onclick="changePart('handle', 'Handle_Pacherwood', this)">パッカウッド（ミディアムブラウン）</button>
                            <button class="p-MadeToOrder__option-material p-MadeToOrder__option-material--richBrown" type="button" onclick="changePart('handle', 'Handle_Walnut', this)">ウォールナット（リッチブラウン）</button>
                            <button class="p-MadeToOrder__option-material p-MadeToOrder__option-material--naturalBeige" type="button" onclick="changePart('handle', 'Handle_Maple', this)">メープル（ナチュラルベージュ）</button>
                            <button class="p-MadeToOrder__option-material p-MadeToOrder__option-material--warmRed" type="button" onclick="changePart('handle', 'Handle_Cherry', this)">チェリー（ウォームレッド）</button>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="p-MadeToOrder-OrderFlow">
        <div class="p-MadeToOrder-OrderFlow__inner inner">

            <h1 class="p-MadeToOrder-OrderFlow__title">ご注文の流れ</h1>

            <div class="p-MadeToOrder-OrderFlow__contents">

                <div class="p-MadeToOrder-OrderFlow__content">
                    <div class="p-MadeToOrder-OrderFlow__content-number">1</div>
                    <div class="p-MadeToOrder-OrderFlow__content-title">カスタマイズ</div>
                    <div class="p-MadeToOrder-OrderFlow__content-text">刻印内容や仕上げ、柄の素材を選択</div>
                </div>

                <div class="p-MadeToOrder-OrderFlow__content">
                    <div class="p-MadeToOrder-OrderFlow__content-number">2</div>
                    <div class="p-MadeToOrder-OrderFlow__content-title">カートに追加</div>
                    <div class="p-MadeToOrder-OrderFlow__content-text">カスタマイズ内容を確認してカートへ</div>
                </div>

                <div class="p-MadeToOrder-OrderFlow__content">
                    <div class="p-MadeToOrder-OrderFlow__content-number">3</div>
                    <div class="p-MadeToOrder-OrderFlow__content-title">ご注文</div>
                    <div class="p-MadeToOrder-OrderFlow__content-text">カートから注文手続きへ進む</div>
                </div>

                <div class="p-MadeToOrder-OrderFlow__content">
                    <div class="p-MadeToOrder-OrderFlow__content-number">4</div>
                    <div class="p-MadeToOrder-OrderFlow__content-title">製作開始</div>
                    <div class="p-MadeToOrder-OrderFlow__content-text">ご入金確認後、製作を開始（約3週間）</div>
                </div>

                <div class="p-MadeToOrder-OrderFlow__content">
                    <div class="p-MadeToOrder-OrderFlow__content-number">5</div>
                    <div class="p-MadeToOrder-OrderFlow__content-title">お届け</div>
                    <div class="p-MadeToOrder-OrderFlow__content-text">完成次第、丁寧に梱包してお届け</div>
                </div>

            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>