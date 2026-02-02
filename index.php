<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>土地価格相場.com - 透明で、公平な、土地選び</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* ヒーローセクション */
        .hero {
            background:
                linear-gradient(135deg, rgba(245, 235, 224, 0.90) 0%, rgba(214, 204, 194, 0.88) 100%),
                url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: #5a4a42;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 60px 20px;
            position: relative;
            overflow: hidden;
        }

        /* フォールバック用：Unsplashが使えない場合のイラスト背景 */
        @supports not (background: url('https://images.unsplash.com')) {
            .hero {
                background:
                    linear-gradient(135deg, rgba(245, 235, 224, 0.92) 0%, rgba(214, 204, 194, 0.92) 100%),
                    #e8d5c4;
            }
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(90,74,66,0.03)"/></svg>');
            opacity: 0.5;
        }

        .hero-content {
            max-width: 800px;
            z-index: 1;
        }

        .logo {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .catchphrase {
            font-size: 28px;
            font-weight: 300;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .sub-text {
            font-size: 18px;
            margin-bottom: 50px;
            opacity: 0.9;
            line-height: 1.8;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            background: #5a4a42;
            color: white;
            box-shadow: 0 4px 15px rgba(90, 74, 66, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(90, 74, 66, 0.4);
            background: #4a3a32;
        }

        .btn-secondary {
            background: transparent;
            color: #5a4a42;
            border: 2px solid #5a4a42;
        }

        .btn-secondary:hover {
            background: #5a4a42;
            color: white;
        }

        /* 特徴セクション */
        .features {
            padding: 100px 20px;
            background: #f8f9fa;
        }

        .features-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 60px;
            color: #333;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .feature-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #8b7355;
        }

        .feature-description {
            font-size: 15px;
            color: #666;
            line-height: 1.8;
        }

        /* 使い方セクション */
        .how-to-use {
            padding: 100px 20px;
            background: white;
        }

        .steps {
            max-width: 900px;
            margin: 0 auto;
        }

        .step {
            display: flex;
            align-items: center;
            margin-bottom: 50px;
            gap: 40px;
        }

        /* 番号は常に右側に統一 */

        .step-number {
            min-width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #8b7355 0%, #5a4a42 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        .step-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .step-description {
            font-size: 16px;
            color: #666;
            line-height: 1.8;
        }

        /* CTAセクション */
        .final-cta {
            padding: 100px 20px;
            background: linear-gradient(135deg, #8b7355 0%, #5a4a42 100%);
            color: white;
            text-align: center;
        }

        .final-cta h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .final-cta p {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        /* フッター */
        .footer {
            padding: 40px 20px;
            background: #2c3e50;
            color: white;
            text-align: center;
        }

        .footer-text {
            font-size: 14px;
            opacity: 0.8;
        }

        /* レスポンシブ */
        @media (max-width: 768px) {
            .logo {
                font-size: 32px;
            }

            .catchphrase {
                font-size: 20px;
            }

            .sub-text {
                font-size: 16px;
            }

            .section-title {
                font-size: 28px;
            }

            .step {
                flex-direction: column !important;
                text-align: center;
            }

            .step-number {
                min-width: 60px;
                height: 60px;
                font-size: 24px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                width: 100%;
                max-width: 300px;
                margin: 0 auto;
            }

            /* 共通フッターのデザイン */
            .site-footer {
                width: 100%;
                background: #5a4a42;
                /* 焦げ茶 */
                color: #f5ebe0;
                /* ベージュ */
                padding: 20px 0;
                text-align: center;
                margin-top: auto;
                /* 画面下部に押し下げる */
            }

            .footer-content {
                max-width: 800px;
                margin: 0 auto;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 30px;
                flex-wrap: wrap;
                margin-bottom: 15px;
            }

            .footer-link {
                color: #f5ebe0;
                text-decoration: none;
                font-size: 14px;
                transition: opacity 0.3s;
            }

            .footer-link:hover {
                opacity: 0.7;
                text-decoration: underline;
            }

            .copyright {
                font-size: 12px;
                opacity: 0.6;
            }

            /* レスポンシブ対応 */
            @media (max-width: 600px) {
                .footer-content {
                    flex-direction: column;
                    gap: 15px;
                }
            }
        }
    </style>
</head>

<body>
    <!-- ヒーローセクション -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="logo">土地価格相場.com</h1>
            <p class="catchphrase">この土地価格、相場なの？と疑問のあなたに！</p>
            <p class="sub-text">
                営業トークに惑わされない。<br>
                データで見る、本当の土地価値。<br>
                あなたの住宅購入を、中立的にサポートします。
            </p>
            <div class="cta-buttons">
                <a href="user_register.php" class="btn btn-primary">無料で始める</a>
                <a href="login.php" class="btn btn-secondary">ログイン</a>
            </div>
        </div>
    </section>

    <!-- 特徴セクション -->
    <section class="features">
        <div class="features-container">
            <h2 class="section-title">3つの特徴</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">🤖</div>
                    <h3 class="feature-title">AIが最適解を提示</h3>
                    <p class="feature-description">
                        3つの質問に答えるだけ。AIがあなたに最適なエリアを診断します。もう迷う必要はありません。
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📈</div>
                    <h3 class="feature-title">10年間の価格推移</h3>
                    <p class="feature-description">
                        過去10年の地価データを可視化。上昇率150%のエリアも一目で分かります。将来価値を見極められます。
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3 class="feature-title">営業に騙されない</h3>
                    <p class="feature-description">
                        「今が買い時」は本当？客観的なデータで検証。住宅購入のセカンドオピニオンとして機能します。
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 使い方セクション -->
    <section class="how-to-use">
        <div class="steps">
            <h2 class="section-title">使い方はシンプル</h2>

            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3 class="step-title">無料登録（30秒）</h3>
                    <p class="step-description">
                        メールアドレスだけで登録完了。クレジットカード不要、完全無料です。
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3 class="step-title">AIで診断</h3>
                    <p class="step-description">
                        予算、優先順位、家族構成の3つの質問に答えるだけ。AIが最適なエリアを提示します。
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3 class="step-title">マップで確認</h3>
                    <p class="step-description">
                        地価の推移、上昇率、周辺環境を一目で確認。納得して次のステップへ進めます。
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 最終CTA -->
    <section class="final-cta">
        <h2>後悔しない土地選びを、今すぐ。</h2>
        <p>登録は30秒。完全無料。クレジットカード不要。</p>
        <div class="cta-buttons">
            <a href="user_register.php" class="btn" style="background: white; color: #5a4a42;">無料で始める</a>
        </div>
    </section>

    <footer class="site-footer">
        <div class="footer-content">
            <a href="index.php" class="footer-link">トップページ</a>

            <a href="#" class="footer-link">利用規約</a>
            <a href="#" class="footer-link">プライバシーポリシー</a>
        </div>
        <p class="copyright">© 2026 土地価格相場.com All rights reserved.</p>
    </footer>
</body>

</html>