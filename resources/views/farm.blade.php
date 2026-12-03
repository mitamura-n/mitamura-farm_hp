@php($publicCopy = app()->environment('production') && (!config('farm.preview_require_login') || config('farm.verification_mode')))
<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">@include('seo-head')
    <link rel="icon" type="image/png" sizes="any" href="/images/brand/favicon-transparent.png?v=3">
    <link rel="apple-touch-icon" href="/images/brand/favicon-transparent.png?v=3">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/brand-theme.css?v=27">
</head>

<body>
    @if (config('farm.verification_mode'))
        <div class="preview">本番動作確認 <span>実際の注文ではありません。返信先には農園Gmailを入力してください。</span></div>
    @endif
    @unless ($publicCopy)
        <div class="preview">制作プレビュー <span>開発用プレビューです。受付はテスト用の情報でお試しください。@include('mail-mode')</span></div>
    @endunless
    <header><a class="brand brand-image" href="#" aria-label="三田村農園 ホーム"><img
                src="/images/brand/mitamura-main-transparent.png?v=1" alt="三田村農園 MITAMURA FARM" width="1462"
                height="1076"></a><button class="menu" aria-expanded="false" aria-controls="navigation">メニュー</button>
        <nav id="navigation"><a href="#heritage">農園の物語</a><a href="#story">育て方</a><a href="#products">お米と商品</a><a
                href="#guide">ご注文の流れ</a><a class="nav-cta" href="#products">商品・価格を見る ↗</a>
            @include('instagram-link', ['mobileMenu' => true])
        </nav>
    </header>
    <main>
        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow">福井・越前　日野山の麓から</p>
                <h1>この田んぼを、<br>つないでゆく。</h1>
                <p class="lead">先祖代々守ってきた田んぼを、いま、私へ。<br>日野山の麓、日野川の水で育てたお米を、<br>あなたの食卓へ。</p>
                <div class="hero-actions"><a class="button" href="#products">お米を選ぶ <span>↓</span></a><a
                        class="hero-product-link" href="#heritage">農園の物語を読む ↗</a></div>
                <p class="hero-note">農薬・肥料を使わず育てたコシヒカリ<br>玄米 ／ 白米 ／ 分づき米</p>
            </div>
            <div class="landscape"><img class="farm-hero-photo" src="/images/legacy/photo_taue_2019.jpg"
                    alt="三田村農園の田んぼで田植え機に乗る生産者。旧HPに掲載された2019年の田植え風景" width="640" height="360" fetchpriority="high">
                <!--以下の掲載めもCursorから削除-->
                <!--<span class="image-label">三田村農園の田植え風景 ／ 旧HP掲載写真（2019年！！！！！！！）</span>-->
                <div class="vertical">山と、水と、家族の田んぼ。</div>
            </div>
        </section>
        <div class="strip"><span>越前・日野山の麓</span><i></i><span>日野川の水</span><i></i><span>代々つなぐ田んぼ</span></div>
        @include('heritage')
        <section id="story" class="story section">
            <div>
                <p class="eyebrow">OUR PHILOSOPHY</p>
                <h2>毎日食べるものだから、<br>育て方を大切に。</h2>
            </div>
            <div>
                <p class="body-lead">三田村農園がご案内するのは、<br>農薬・肥料を使わずに育てたコシヒカリ。</p>
                <p>福井県越前市の三田村農園では、農薬・化学肥料・有機肥料を使わず、自然の土の力を大切にした米づくりを続けています。収穫後の乾燥から籾摺りまで自家で行い、玄米は15℃以下で低温保管。白米はご注文後に精米してお届けします。
                </p>
                <div class="natural-rice-intro">
                    <h3>自然農法・自然米をお探しの方へ</h3>
                    <p>三田村農園では、農薬・化学肥料・有機肥料を使わず、コシヒカリを育てています。田植えから草の管理、収穫まで、農園で行っている米づくりをご紹介します。</p>
                </div>
                <div class="principles">
                    <article><span>01</span>
                        <h3>農薬を使わない</h3>
                        <p>栽培中に農薬を使わず育てています。</p>
                    </article>
                    <article><span>02</span>
                        <h3>肥料を使わない</h3>
                        <p>無施肥の栽培に取り組んでいます。</p>
                    </article>
                    <article><span>03</span>
                        <h3>食卓に合わせて選べる</h3>
                        <p>玄米・白米・分づき米から選べます。</p>
                    </article>
                </div>
            </div>
        </section>
        <section id="products" class="section products">
            <div class="section-top">
                <div>
                    <p class="eyebrow">OUR PRODUCTS</p>
                    <h2>あなたの食卓に、<br>ちょうどいいお米を。</h2>
                </div>
                <p>同じコシヒカリを、お好みの精米で。<br>米粉・米ぬかもご案内します。</p>
            </div>@include('purchase-help')<div class="product-grid">
                <article class="product">
                    <img class="rice-product-photo" src="/images/products/brown-rice.jpg" width="1122" height="1402"
                        loading="lazy" decoding="async" alt="田んぼを背景に、赤い器に盛った三田村農園の玄米">
                    <div class="product-body"><small>お米の風味を楽しむ</small>
                        <h3>玄米</h3>
                        <p>ぬか層を残したお米。炊き方や浸水時間は、ご使用の炊飯器に合わせて調整してください。</p>
                        <p class="price">{{ $products['玄米']->unit_label }}
                            <strong>{{ $products['玄米']->price_yen === null ? '価格はお問い合わせ' : number_format($products['玄米']->price_yen) . '円（税込）' }}</strong>
                        </p><small class="fee-note">送料別</small><button class="product-choice" type="button" data-product="玄米"
                            @disabled(!$products['玄米']->active)>玄米を選ぶ</button>
                    </div>
                </article>
                <article class="product">
                    <img class="rice-product-photo" src="/images/products/white-rice.jpg" width="1122" height="1402"
                        loading="lazy" decoding="async" alt="田んぼを背景に、赤い器に盛った三田村農園の白米">
                    <div class="product-body"><small>いつものごはんに</small>
                        <h3>白米</h3>
                        <p>毎日のごはんに。ご注文後に精米してお届けします。ぬか層を取り除いた白米で、いつもの食卓に取り入れやすい選択です。</p>
                        <p class="price">{{ $products['白米']->unit_label }}
                            <strong>{{ $products['白米']->price_yen === null ? '価格はお問い合わせ' : number_format($products['白米']->price_yen) . '円（税込）' }}</strong>
                        </p><small class="fee-note">精米料・送料別</small><button class="product-choice" type="button" data-product="白米"
                            @disabled(!$products['白米']->active)>白米を選ぶ</button>
                    </div>
                </article>
                <article class="product">
                    <figure class="rice-product-figure">
                        <img class="rice-product-photo" src="/images/products/partially-milled-5bu.jpg" width="1122" height="1402"
                            loading="lazy" decoding="async" alt="田んぼを背景に、赤い器に盛った三田村農園の5分づき米">
                        <figcaption>写真は5分づき</figcaption>
                    </figure>
                    <div class="product-body"><small>玄米と白米のあいだ</small>
                        <h3>分づき米</h3>
                        <p>玄米と白米のあいだで、好みに合わせたい方へ。ぬか層を一部残して精米します。ご希望の度合いをフォームへご入力ください。</p>
                        <p class="price">{{ $products['分づき米']->unit_label }}
                            <strong>{{ $products['分づき米']->price_yen === null ? '価格はお問い合わせ' : number_format($products['分づき米']->price_yen) . '円（税込）' }}</strong>
                        </p><small class="fee-note">精米料・送料別</small><button class="product-choice" type="button" data-product="分づき米"
                            @disabled(!$products['分づき米']->active)>分づき米を選ぶ</button>
                    </div>
                </article>
            </div>
            <div class="subproducts">
                <article id="rice-flour-product"><img class="flour-photo" src="/images/products/rice-flour-1kg.jpg" width="1122" height="1402"
                        loading="lazy" decoding="async" alt="田んぼを背景に撮影した三田村農園の米粉1kg入りの袋">
                    <div>
                        <h3>米粉</h3>
                        <p>農園のコシヒカリを白米に精米し、専門業者で製粉した上新粉。お菓子づくりや料理に。</p>
                        <p class="price">{{ $products['米粉']->unit_label }}
                            <strong>{{ $products['米粉']->price_yen === null ? '価格はお問い合わせ' : number_format($products['米粉']->price_yen) . '円（税込）' }}</strong>
                        </p>
                        <small class="fee-note">送料別</small>
                        <button class="product-choice" type="button" data-product="米粉" @disabled(!$products['米粉']->active)>米粉を選ぶ</button>
                        <a class="information-link rice-flour-link" href="/rice-flour">米粉の使い方を見る →</a>
                    </div>
                </article>
                <article id="rice-bran-product">
                    <figure class="bran-photo">
                        <img src="/images/products/rice-bran-sample.jpg" width="1122" height="1402" loading="lazy"
                            decoding="async" alt="田んぼを背景に撮影した三田村農園の米ぬかの袋">
                        <figcaption>撮影用は2kg</figcaption>
                    </figure>
                    <div>
                        <h3>米ぬか</h3>
                        <p>農園のコシヒカリからとれた米ぬか。用途・保存方法は注文相談で確認します。</p>
                        <p class="price">{{ $products['米ぬか']->unit_label }}
                            <strong>{{ $products['米ぬか']->price_yen === null ? '価格はお問い合わせ' : number_format($products['米ぬか']->price_yen) . '円（税込）' }}</strong>
                        </p>
                        <small class="fee-note">送料別</small>
                        <button class="product-choice" type="button" data-product="米ぬか" @disabled(!$products['米ぬか']->active)>{{ $products['米ぬか']->active ? '米ぬかを選ぶ' : '米ぬかは受付停止中' }}</button>
                    </div>
                </article>
            </div>@include('sales-conditions')<p class="pending">
                商品価格・精米料は税込です。お米の重量は玄米基準です。在庫と、送料・精米料などを含む合計は返信でご案内します。玄米粉は現在の案内対象に含めていません。</p>
        </section>
        @include('customer-voices')
        <section id="guide" class="section guide">
            <p class="eyebrow">HOW TO ORDER</p>
            <h2>ご注文からお届けまで</h2>
            <div class="steps order-steps" role="list" aria-label="ご注文から発送までの4ステップ">
                <article role="listitem"><b>01</b>
                    <h3>ご希望を送る</h3>
                    <p>商品・数量・お届け先の都道府県をフォームへ。送信後、受付メールが届きます。</p>
                </article>
                <article role="listitem"><b>02</b>
                    <h3>お見積もりを確認</h3>
                    <p>在庫を確認し、商品代金・精米料・送料・手数料を含む合計金額をメールでご案内します。</p>
                </article>
                <article role="listitem"><b>03</b>
                    <h3>ご了承後に注文確定</h3>
                    <p>金額・内容にご了承いただいてから注文を確定し、お支払い・発送の手順をご案内します。</p>
                </article>
                <article role="listitem"><b>04</b>
                    <h3>お支払い・精米・発送</h3>
                    <p>銀行振込・郵便振替・カード払いはお支払い確認後、代引きは注文確定後、通常2〜3営業日以内に発送します。</p>
                </article>
            </div>
            <p class="order-payment-note">営業日は土日・祝日を除きます。<br><a href="#payment-methods">お支払い方法・期限・手数料を見る ↑</a></p>
            <a class="button" href="#contact">お見積もりフォームへ <span>↓</span></a>
            <p class="pending">フォーム送信時点では注文は確定せず、お支払いも発生しません。<a
                    href="#delivery">送料・発送・返品条件</a>をご確認ください。@unless ($publicCopy)
                    開発中はテスト用の情報だけをご入力ください。
                @endunless
            </p>
        </section>
        <section id="delivery" class="section information-summary">
            <p class="eyebrow">DELIVERY & RETURNS</p>
            <h2>送料・発送・返品について</h2>
            <p>送料は地域・梱包内容に応じて、お見積もりでご案内します。<br>銀行振込・郵便振替は入金確認後、代引きは注文確定後、通常2〜3営業日以内に発送します。<br>変更・キャンセルはお早めにメールでご連絡ください。
            </p><a class="information-link" href="/shipping">送料表・発送・返品の詳細を見る →</a>
        </section>
        <section id="faq" class="section faq">
            <p class="eyebrow">QUESTIONS</p>
            <h2>よくあるご質問</h2>
            <details>
                <summary>玄米・白米・分づき米の違いは？</summary>
                <p>ぬか層をどの程度残すかが異なります。玄米はぬか層を残し、白米は取り除いています。分づき米はその中間で、精米度合いはフォームで選べます。対応可否は返信でご案内します。</p>
            </details>
            <details>
                <summary>価格や送料はどこで確認できますか？</summary>
                <p>商品案内に価格を記載しています。最新の商品代金・精米料・送料は、注文相談への返信でご案内し、ご了承後に確定します。</p>
            </details>
            <details>
                <summary>今すぐ注文できますか？</summary>
                <p>フォームからご希望をお知らせいただき、在庫・金額のご案内にご了承いただいてから確定します。@if (!$publicCopy)
                        このページは開発中のため、実際のご注文は受け付けていません。
                    @elseif(!config('farm.inquiries_enabled'))
                        現在フォーム受付を停止しています。
                    @endif
                </p>
            </details>
            <details>
                <summary>注文してから何日で発送されますか？</summary>
                <p>銀行振込・郵便振替は入金確認後、代引きは注文確定後、通常2〜3営業日以内（土日・祝日を除く）に発送します。遅れる場合はメールでご案内します。<a
                        href="#delivery">送料・発送の詳細</a>もご確認ください。</p>
            </details>
        </section>
        @include('wellness')
        <section id="contact" class="section contact">
            <div>
                <p class="eyebrow">CONTACT</p>
                <h2>ご希望を送って、<br>お届け金額を確認。</h2>
                <p>商品・数量・お届け先の都道府県をお知らせください。<br>在庫と、精米料・送料を含む金額をご案内します。<br>内容にご了承いただいてから、注文確定となります。</p>
                <p class="pending">お問い合わせ・注文相談は、記録が残るフォームまたはメールで承ります。<br><a
                        href="mailto:{{ config('farm.email') }}">{{ config('farm.email') }}</a><br>{{ config('farm.address') }}@unless ($publicCopy)
                    <br>プレビューでは個人情報を入力せずお試しください。
                @endunless
            </p>
        </div>@include('request-form')
    </section>
    <section id="sales-info" class="section information-summary">
        <h2>販売についてのご案内</h2>
        <p>お支払い方法や販売条件、農園の連絡先をご案内します。</p><a class="information-link" href="/tokushoho">特定商取引法に基づく表記 →</a>
    </section>
    <section id="privacy-policy" class="section information-summary">
        <h2>個人情報の取り扱い</h2>
        <p>お問い合わせ・ご注文に伴う個人情報の利用目的と管理についてご案内します。</p><a class="information-link" href="/privacy">プライバシーポリシー →</a>
    </section>
</main>
<footer><a class="brand brand-image footer-brand" href="#" aria-label="三田村農園 ホーム"><img
            src="/images/brand/mitamura-main-transparent.png?v=1" alt="三田村農園 MITAMURA FARM" width="1462"
            height="1076" loading="lazy"></a>
    <p>自然と育てる。毎日の食卓へ。</p>
    <nav class="information-footer" aria-label="農園へのリンク">
        <a href="#contact">お問い合わせ</a>
        @include('instagram-link')
    </nav>
    @unless ($publicCopy)
        <p class="legal">公開前の確認事項：事業者情報・特定商取引法に基づく表記・プライバシーポリシー・商品表示</p>
    @endunless
    <small>
        <a href="/tokushoho">特定商取引法に基づく表記</a> · <a href="/privacy">プライバシーポリシー</a> · <a
            href="/shipping">送料・発送・返品</a> © 三田村農園 @unless ($publicCopy)
            · 制作プレビュー
        @endunless
    </small>
</footer>@include('inquiry-confirmation')
<script src="/product-quantity.js?v=2"></script>
<script src="/price-estimate.js?v=2"></script>
<script src="/order-form.js?v=12"></script>@include('analytics')
</body>

</html>
