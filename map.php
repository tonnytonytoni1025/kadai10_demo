<?php
session_start();
require_once('funcs.php');
sschk(); // ログインチェック

require_once('env.php');

// DB接続
$pdo = db_conn();

// 各エリアの2015年と2024年の価格を取得
$stmt = $pdo->prepare("
    SELECT 
        area_name,
        MAX(CASE WHEN year = 2015 THEN price END) as price_2015,
        MAX(CASE WHEN year = 2024 THEN price END) as price_2024
    FROM land_prices 
    WHERE year IN (2015, 2024)
    GROUP BY area_name
");
$status = $stmt->execute();

if ($status === false) {
    sql_error($stmt);
}

$areas_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// JavaScriptで使える形式に整形（上昇率を計算）
$map_data = [];
foreach ($areas_data as $area) {
    $price_2015 = $area['price_2015'];
    $price_2024 = $area['price_2024'];

    // 上昇率を計算（％）
    $growth_rate = round((($price_2024 - $price_2015) / $price_2015) * 100, 1);

    $map_data[$area['area_name']] = [
        'price_2015' => $price_2015,
        'price_2024' => $price_2024,
        'growth_rate' => $growth_rate
    ];
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>福岡エリア地価マップ - 土地価格相場.com</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5ebe0;
            color: #5a4a42;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        /* ヘッダー変更 */
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #5a4a42;
            color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            flex-wrap: wrap;
            gap: 10px;
        }

        .header-bar h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            flex-shrink: 0;
        }

        /* ログアウトボタン */
        .logout-btn {
            padding: 6px 16px;
            background-color: transparent;
            color: #e8d5c4;
            /* 薄いベージュ文字 */
            text-decoration: none;
            border-radius: 20px;
            font-weight: bold;
            transition: all 0.3s;
            border: 1px solid #e8d5c4;
            font-size: 13px;
        }

        .logout-btn:hover {
            background-color: #e8d5c4;
            color: #5a4a42;
        }

        #map {
            width: 100%;
            /* 修正: 「高さ計算」をやめて「残りのスペース全部」にする */
            /* height: calc(100vh - 130px); ← これは削除！ */
            flex-grow: 1;
        }

        /* AIレコメンドボタン変更 */
        .ai-recommend-btn {
            position: absolute;
            top: 80px;
            right: 20px;
            padding: 12px 24px;
            /* 紫 → ブロンズ（銅色） */
            background: #8b7355;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(139, 115, 85, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .ai-recommend-btn:hover {
            transform: translateY(-2px);
            background: #5a4a42;
            box-shadow: 0 6px 20px rgba(90, 74, 66, 0.5);
        }

        /* モーダル */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(90, 74, 66, 0.8);
            /* 背景も茶色系の透過に */
            z-index: 2000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .option-btn {
            display: block;
            width: 100%;
            padding: 14px 20px;
            margin-bottom: 10px;
            background: #f8f6f4;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
            color: #5a4a42;
        }

        .option-btn:hover {
            background: #e8d5c4;
            border-color: #8b7355;
        }

        /* 選択状態のボタン色変更 */
        .option-btn.selected {
            background: #5a4a42;
            /* 焦げ茶 */
            color: white;
            border-color: #5a4a42;
        }

        /* 診断ボタン色変更 */
        .diagnose-btn {
            width: 100%;
            padding: 16px;
            background: #8b7355;
            /* ブロンズ */
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .diagnose-btn:hover:not(:disabled) {
            background: #5a4a42;
        }

        /* 診断結果エリア色変更 */
        .result-area {
            background: linear-gradient(135deg, #8b7355 0%, #5a4a42 100%);
            /* 茶系グラデ */
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
        }

        .reason-item {
            background: #f8f6f4;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #8b7355;
            /* 左線もブロンズに */
            color: #5a4a42;
        }

        .reason-item strong {
            color: #8b7355;
        }

        .view-map-btn {
            width: 100%;
            padding: 16px;
            background: #5a4a42;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        /* フィルターパネル */
        /* map.php の <style> 内 */

        .filter-panel {
            /* 修正: 背景色を確実に指定して透けさせない */
            background: #f5ebe0;
            /* 修正: 上の線を少し濃いブロンズに */
            border-top: 2px solid #8b7355;

            /* 修正: 天地（上下）の余白を 15px → 25px に拡大！ */
            padding: 25px 20px;

            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;

            /* 修正: これ以上潰れないように固定 */
            flex-shrink: 0;
            z-index: 10;
            /* マップより手前に表示 */
        }

        .filter-select {
            border: 1px solid #8b7355;
            color: #5a4a42;
        }

        .reset-btn {
            background: #8b7355;
        }

        /* Info Window（吹き出し）のデザイン */
        .info-window h3 {
            margin: 0 0 10px 0;
            color: #5a4a42;
            font-size: 18px;
            border-bottom: 2px solid #8b7355;
            /* 下線をブロンズに */
            padding-bottom: 5px;
        }

        /* 矢印の色 */
        .price-comparison div:nth-child(2) {
            color: #8b7355 !important;
        }

        .description {
            background-color: #f8f6f4;
            border-left: 4px solid #5a4a42;
            /* 左線を焦げ茶に */
            color: #5a4a42;
        }

        /* レスポンシブは維持 */
        @media (max-width: 768px) {
            .ai-recommend-btn {
                /* topを 70px から 120px に変更して、もっと下に下げる */
                top: 120px;
                right: 110px;
                padding: 10px 20px;
                font-size: 13px;
            }
        }
    </style>

</head>

<body>
    <!-- ヘッダーバー -->
    <div class="header-bar">
        <h1>🗺️ 土地価格相場.com</h1>
        <div class="header-right">
            <span class="user-info">
                <?php echo h($_SESSION["name"]); ?>さん
                <?php if ($_SESSION["kanri_flg"] == 1) { ?>
                    <span style="background-color: rgba(255, 255, 255, 0.3); padding: 2px 6px; border-radius: 3px; font-size: 10px; margin-left: 3px;">管理者</span>
                <?php } ?>
            </span>
            <a href="logout.php" class="logout-btn">ログアウト</a>
        </div>
    </div>

    <!-- Google Map表示エリア -->
    <div id="map"></div>

    <!-- フィルターパネル - マップの下に配置 -->
    <div class="filter-panel">
        <span class="filter-label">🔍 絞り込み:</span>

        <select id="growthFilter" class="filter-select">
            <option value="all">上昇率：全て</option>
            <option value="50">50%以上</option>
            <option value="100">100%以上</option>
        </select>

        <select id="priceFilter" class="filter-select">
            <option value="all">価格帯：全て</option>
            <option value="0-100">100万円以下</option>
            <option value="100-200">100〜200万円</option>
            <option value="200-">200万円以上</option>
        </select>

        <button id="resetFilter" class="reset-btn">リセット</button>
    </div>

    <!-- AIレコメンドボタン -->
    <button class="ai-recommend-btn" onclick="openModal()">🤖 AIおすすめ診断</button>

    <!-- AIレコメンドモーダル -->
    <div id="aiModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>

            <!-- 質問フォーム -->
            <div id="questionForm">
                <h2>🤖 AIおすすめ診断</h2>
                <p class="modal-subtitle">3つの質問に答えるだけで、あなたに最適なエリアを診断します</p>

                <!-- 質問1: 予算 -->
                <div class="question-group">
                    <label class="question-label">1. 土地の予算はどのくらいですか？</label>
                    <button class="option-btn" data-question="budget" data-value="low">1,500万円以下</button>
                    <button class="option-btn" data-question="budget" data-value="medium">1,500万〜3,000万円</button>
                    <button class="option-btn" data-question="budget" data-value="high">3,000万円以上</button>
                </div>

                <!-- 質問2: 優先順位 -->
                <div class="question-group">
                    <label class="question-label">2. 何を重視しますか？</label>
                    <button class="option-btn" data-question="priority" data-value="price">価格の安さ</button>
                    <button class="option-btn" data-question="priority" data-value="convenience">利便性（駅・商業施設）</button>
                    <button class="option-btn" data-question="priority" data-value="growth">将来の資産価値</button>
                </div>

                <!-- 質問3: 家族構成 -->
                <div class="question-group">
                    <label class="question-label">3. 家族構成を教えてください</label>
                    <button class="option-btn" data-question="family" data-value="single">単身</button>
                    <button class="option-btn" data-question="family" data-value="couple">夫婦のみ</button>
                    <button class="option-btn" data-question="family" data-value="kids">子育て世代</button>
                </div>

                <button class="diagnose-btn" id="diagnoseBtn" disabled onclick="diagnose()">診断する</button>
            </div>

            <!-- 診断結果 -->
            <div id="resultContent" class="result-content">
                <h2>診断結果</h2>
                <div class="result-area">
                    <h3 id="resultAreaName"></h3>
                    <p>があなたにおすすめです！</p>
                </div>
                <ul class="reason-list" id="reasonList"></ul>
                <button class="view-map-btn" onclick="viewOnMap()">マップで確認する</button>
            </div>
        </div>
    </div>

    <script>
        let map;
        let infoWindow;
        let markers = {};
        let selectedAnswers = {};
        let recommendedArea = null;

        const areasData = <?php echo json_encode($map_data); ?>;

        const locations = {
            '福岡市中央区': {
                lat: 33.5904,
                lng: 130.4017,
                data: areasData['福岡市中央区'],
                description: '天神・薬院エリア。元々高くて、ジワジワ上がっている',
                features: {
                    convenience: 5,
                    price: 1,
                    growth: 2,
                    family: 2
                }
            },
            '糟屋郡': {
                lat: 33.7128,
                lng: 130.4397,
                data: areasData['糟屋郡'],
                description: '新宮エリア。安かったのに、急カーブで上昇中（コスパ最強）',
                features: {
                    convenience: 3,
                    price: 5,
                    growth: 5,
                    family: 5
                }
            },
            '糸島市': {
                lat: 33.5567,
                lng: 130.1939,
                data: areasData['糸島市'],
                description: '人気上昇中だが、まだ買いやすい',
                features: {
                    convenience: 2,
                    price: 4,
                    growth: 4,
                    family: 4
                }
            },
            '福岡市東区': {
                lat: 33.6500,
                lng: 130.4333,
                data: areasData['福岡市東区'],
                description: 'アイランドシティ。バケモノ級の倍増エリア',
                features: {
                    convenience: 4,
                    price: 3,
                    growth: 5,
                    family: 3
                }
            }
        };

        // オプションボタンのイベント
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const question = this.dataset.question;
                const value = this.dataset.value;

                document.querySelectorAll(`[data-question="${question}"]`).forEach(b => {
                    b.classList.remove('selected');
                });
                this.classList.add('selected');

                selectedAnswers[question] = value;

                if (Object.keys(selectedAnswers).length === 3) {
                    document.getElementById('diagnoseBtn').disabled = false;
                }
            });
        });

        function openModal() {
            document.getElementById('aiModal').classList.add('active');
            document.getElementById('questionForm').style.display = 'block';
            document.getElementById('resultContent').classList.remove('active');
            selectedAnswers = {};
            document.querySelectorAll('.option-btn').forEach(btn => btn.classList.remove('selected'));
            document.getElementById('diagnoseBtn').disabled = true;
        }

        function closeModal() {
            document.getElementById('aiModal').classList.remove('active');
        }

        function diagnose() {
            let scores = {};

            Object.keys(locations).forEach(areaName => {
                const area = locations[areaName];
                let score = 0;

                if (selectedAnswers.priority === 'price') {
                    score += area.features.price * 3;
                } else if (selectedAnswers.priority === 'convenience') {
                    score += area.features.convenience * 3;
                } else if (selectedAnswers.priority === 'growth') {
                    score += area.features.growth * 3;
                }

                if (selectedAnswers.family === 'kids') {
                    score += area.features.family * 2;
                }

                if (selectedAnswers.budget === 'low') {
                    score += area.features.price * 2;
                } else if (selectedAnswers.budget === 'high') {
                    score += area.features.convenience * 2;
                }

                scores[areaName] = score;
            });

            recommendedArea = Object.keys(scores).reduce((a, b) => scores[a] > scores[b] ? a : b);

            showResult(recommendedArea);
        }

        function showResult(areaName) {
            const area = locations[areaName];
            const price2024Man = Math.round(area.data.price_2024 / 10000);
            const growthRate = area.data.growth_rate;

            document.getElementById('resultAreaName').textContent = areaName;

            const reasons = [];
            if (selectedAnswers.priority === 'price') {
                reasons.push(`<li class="reason-item"><strong>✅ 予算内で購入可能</strong><br>現在の価格: ${price2024Man.toLocaleString()}万円/㎡</li>`);
            }
            if (selectedAnswers.priority === 'growth') {
                reasons.push(`<li class="reason-item"><strong>✅ 高い上昇率</strong><br>過去10年で+${growthRate}%の成長</li>`);
            }
            if (selectedAnswers.family === 'kids') {
                reasons.push(`<li class="reason-item"><strong>✅ 子育て環境が充実</strong><br>新しい家族が増加中のエリア</li>`);
            }

            reasons.push(`<li class="reason-item"><strong>✅ バランスの良い立地</strong><br>${area.description}</li>`);

            document.getElementById('reasonList').innerHTML = reasons.join('');

            document.getElementById('questionForm').style.display = 'none';
            document.getElementById('resultContent').classList.add('active');
        }

        function viewOnMap() {
            closeModal();

            if (recommendedArea && markers[recommendedArea]) {
                const area = locations[recommendedArea];
                map.setCenter({
                    lat: area.lat,
                    lng: area.lng
                });
                map.setZoom(13);

                google.maps.event.trigger(markers[recommendedArea], 'click');
            }
        }

        function getMarkerColor(growthRate) {
            if (growthRate >= 100) return '#ff6b6b';
            if (growthRate >= 50) return '#ffd93d';
            return '#6bcf7f';
        }

        function getGrowthClass(growthRate) {
            if (growthRate >= 100) return 'high';
            if (growthRate >= 50) return 'medium';
            return 'low';
        }

        function applyFilter() {
            const growthFilter = document.getElementById('growthFilter').value;
            const priceFilter = document.getElementById('priceFilter').value;

            Object.keys(markers).forEach(areaName => {
                const marker = markers[areaName];
                const area = locations[areaName];
                const growthRate = area.data.growth_rate;
                const price2024Man = Math.round(area.data.price_2024 / 10000);

                let showMarker = true;

                if (growthFilter !== 'all') {
                    const minGrowth = parseInt(growthFilter);
                    if (growthRate < minGrowth) {
                        showMarker = false;
                    }
                }

                if (priceFilter !== 'all') {
                    if (priceFilter === '0-100' && price2024Man > 100) {
                        showMarker = false;
                    } else if (priceFilter === '100-200' && (price2024Man < 100 || price2024Man > 200)) {
                        showMarker = false;
                    } else if (priceFilter === '200-' && price2024Man < 200) {
                        showMarker = false;
                    }
                }

                marker.setVisible(showMarker);
            });
        }

        function resetFilter() {
            document.getElementById('growthFilter').value = 'all';
            document.getElementById('priceFilter').value = 'all';
            applyFilter();
        }

        function initMap() {
            const mapStyles = [{
                    featureType: "poi",
                    stylers: [{
                        visibility: "off"
                    }]
                },
                {
                    featureType: "road.local",
                    elementType: "labels",
                    stylers: [{
                        visibility: "off"
                    }]
                },
                {
                    featureType: "administrative",
                    elementType: "labels.text",
                    stylers: [{
                        visibility: "on"
                    }]
                }
            ];

            map = new google.maps.Map(document.getElementById("map"), {
                center: {
                    lat: 33.6,
                    lng: 130.4
                },
                zoom: 10,
                mapTypeControl: false, // 地図/航空写真切り替えを非表示
                streetViewControl: false,
                fullscreenControl: true,
                styles: mapStyles
            });

            infoWindow = new google.maps.InfoWindow();

            Object.keys(locations).forEach(areaName => {
                const area = locations[areaName];
                const growthRate = area.data.growth_rate;
                const markerColor = getMarkerColor(growthRate);

                const marker = new google.maps.Marker({
                    position: {
                        lat: area.lat,
                        lng: area.lng
                    },
                    map: map,
                    title: areaName,
                    animation: google.maps.Animation.DROP,
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 12,
                        fillColor: markerColor,
                        fillOpacity: 0.9,
                        strokeColor: '#ffffff',
                        strokeWeight: 3
                    },
                    label: {
                        text: '+' + growthRate + '%',
                        color: '#ffffff',
                        fontSize: '12px',
                        fontWeight: 'bold'
                    }
                });

                markers[areaName] = marker;

                marker.addListener("click", () => {
                    const price2015Man = Math.round(area.data.price_2015 / 10000);
                    const price2024Man = Math.round(area.data.price_2024 / 10000);
                    const price2015Display = price2015Man.toLocaleString();
                    const price2024Display = price2024Man.toLocaleString();
                    const growthClass = getGrowthClass(growthRate);

                    const contentString = `
                        <div class="info-window">
                            <h3>${areaName}</h3>
                            <div class="growth-rate ${growthClass}">📈 +${growthRate}%</div>
                            <div class="price-comparison">
                                <div class="price-item">
                                    <div class="year">2015年</div>
                                    <div class="price">${price2015Display}<span style="font-size:12px;">万円</span></div>
                                </div>
                                <div style="display: flex; align-items: center; font-size: 20px; color: #667eea;">→</div>
                                <div class="price-item">
                                    <div class="year">2024年</div>
                                    <div class="price">${price2024Display}<span style="font-size:12px;">万円</span></div>
                                </div>
                            </div>
                            <div class="description">${area.description}</div>
                            <div style="font-size: 11px; color: #999; text-align: center; margin-top: 10px;">※単位: 万円/㎡</div>
                        </div>
                    `;

                    infoWindow.setContent(contentString);
                    infoWindow.open(map, marker);
                });
            });

            document.getElementById('growthFilter').addEventListener('change', applyFilter);
            document.getElementById('priceFilter').addEventListener('change', applyFilter);
            document.getElementById('resetFilter').addEventListener('click', resetFilter);
        }

        window.initMap = initMap;
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=<?= $google_map_api_key ?>&callback=initMap" async defer></script>
</body>

</html>