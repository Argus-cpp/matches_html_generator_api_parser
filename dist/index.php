<?php
header('Content-Type: text/html; charset=utf-8');

// тут чтобы хранить API токен в безопасности.
$API_TOKEN = 'KtDr8ngOQRjW2p7XAP3gVYn0kEPa1WB7IbwoUqceEb64BBud-Jw'; // ЗАМЕНИТЕ НА РЕАЛЬНЫЙ ТОКЕН

if (isset($_GET['action']) && $_GET['action'] === 'api') {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    $path = $_GET['path'] ?? '';
    $url = "https://api.pandascore.co" . $path;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $API_TOKEN,
        "Accept: application/json"
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    http_response_code($http_code);
    echo $response;
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <!-- Основные SEO метатеги -->
    <title>Киберспортивные матчи | Актуальное расписание киберспортивных турниров</title>
    <meta name="description" content="Расписание киберспортивных матчей на сегодня, вчера и завтра Свежие результаты, расписание матчей CS2, Dota 2, LoL, Valorant и других дисциплин. Актуальные данные от PandaScore.">
    <meta name="keywords" content="киберспорт, матчи, расписание, результаты, CS2, Dota 2, League of Legends, Valorant, сегодня, вчера, завтра, турниры, киберспортивные матчи, расписание матчей, результаты матчей, киберспорт сегодня, киберспорт расписание">
    <meta name="author" content="CyberSports News">
    <meta name="copyright" content="CyberSports News">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="googlebot" content="index, follow">
    <meta name="yandex" content="index, follow">
    <meta name="revisit-after" content="1 day">
    <meta name="language" content="Russian">
    <meta name="distribution" content="global">
    <meta name="rating" content="General">

    <!-- Canonical URL -->
    <link rel="canonical" href="https://data.hellspace.ru/matches/">
    <link rel="alternate" hreflang="ru" href="https://data.hellspace.ru/matches/">
    <link rel="alternate" hreflang="x-default" href="https://data.hellspace.ru/matches/">

    <!-- Open Graph (Facebook, VK, Telegram) -->
    <meta property="og:title" content="Киберспортивные матчи | Актуальное расписание киберспортивных турниров">
    <meta property="og:description" content="Расписание киберспортивных матчей на сегодня, вчера и завтра. CS2, Dota 2, LoL, Valorant и другие дисциплины. Результаты матчей и турнирная таблица.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://data.hellspace.ru/matches/">
    <meta property="og:image" content="https://data.hellspace.ru/matches/og-image.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Киберспортивные матчи - расписание и результаты">
    <meta property="og:site_name" content="CyberSports News">
    <meta property="og:locale" content="ru_RU">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Киберспортивные матчи | Актуальное расписание киберспортивных турниров">
    <meta name="twitter:description" content="Расписание киберспортивных матчей на сегодня, вчера и завтра. Актуальные данные от PandaScore.">
    <meta name="twitter:image" content="https://data.hellspace.ru/matches/twitter-image.jpg">
    <meta name="twitter:site" content="@cybersports">
    <meta name="twitter:creator" content="@cybersports">

    <!-- Dublin Core -->
    <meta name="DC.title" content="Киберспортивные матчи - расписание и результаты">
    <meta name="DC.creator" content="CyberSports News">
    <meta name="DC.subject" content="Киберспорт, расписание матчей, результаты">
    <meta name="DC.description" content="Актуальное расписание киберспортивных матчей">
    <meta name="DC.date" content="2026">
    <meta name="DC.type" content="Collection">
    <meta name="DC.format" content="text/html">
    <meta name="DC.language" content="ru">

    <!-- Геотаргетинг -->
    <meta name="geo.region" content="RU">
    <meta name="geo.placename" content="Russia">
    <meta name="geo.position" content="55.751244;37.618423">
    <meta name="ICBM" content="55.751244, 37.618423">

    <!-- Мобильная оптимизация -->
    <meta name="format-detection" content="telephone=no">
    <meta name="HandheldFriendly" content="True">
    <meta name="MobileOptimized" content="320">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="CyberSports">

    <!-- Preconnect для ускорения загрузки -->
    <link rel="preconnect" href="https://code.jquery.com" crossorigin>
    <link rel="dns-prefetch" href="https://code.jquery.com">

    <!-- Favicon и иконки -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎮</text></svg>">
    <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎮</text></svg>">

    <!-- Schema.org комплексная разметка -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "Organization",
                "@id": "https://data.hellspace.ru/matches/#organization",
                "name": "CyberSports News",
                "url": "https://data.hellspace.ru/matches/",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://data.hellspace.ru/matches/logo.png",
                    "width": "512",
                    "height": "512"
                },
                "description": "Киберспортивный портал с актуальным расписанием матчей и результатами турниров",
                "sameAs": [
                    "https://t.me/cybersports",
                    "https://vk.com/cybersports",
                    "https://twitter.com/cybersports"
                ],
                "contactPoint": {
                    "@type": "ContactPoint",
                    "email": "info@cybersports.news",
                    "contactType": "customer service",
                    "availableLanguage": ["Russian", "English"]
                },
                "foundingDate": "2024",
                "founders": [
                    {
                        "@type": "Person",
                        "name": "CyberSports Team"
                    }
                ]
            },
            {
                "@type": "WebSite",
                "@id": "https://data.hellspace.ru/matches/#website",
                "url": "https://data.hellspace.ru/matches/",
                "name": "CyberSports News",
                "description": "Расписание киберспортивных матчей",
                "publisher": {
                    "@id": "https://data.hellspace.ru/matches/#organization"
                },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "https://data.hellspace.ru/matches/search?q={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@type": "WebPage",
                "@id": "https://data.hellspace.ru/matches/#webpage",
                "url": "https://data.hellspace.ru/matches/",
                "name": "Киберспортивные матчи",
                "description": "Расписание киберспортивных матчей на сегодня, вчера и завтра",
                "inLanguage": "ru-RU",
                "isPartOf": {
                    "@id": "https://data.hellspace.ru/matches/#website"
                },
                "about": {
                    "@type": "Thing",
                    "name": "Киберспорт",
                    "description": "Профессиональные соревнования по компьютерным играм"
                },
                "mainEntity": {
                    "@type": "ItemList",
                    "itemListElement": [
                        {
                            "@type": "ListItem",
                            "position": 1,
                            "name": "Матчи вчера",
                            "url": "https://data.hellspace.ru/matches/#yesterday"
                        },
                        {
                            "@type": "ListItem",
                            "position": 2,
                            "name": "Матчи сегодня",
                            "url": "https://data.hellspace.ru/matches/#today"
                        },
                        {
                            "@type": "ListItem",
                            "position": 3,
                            "name": "Матчи завтра",
                            "url": "https://data.hellspace.ru/matches/#tomorrow"
                        }
                    ]
                }
            },
            {
                "@type": "BreadcrumbList",
                "@id": "https://data.hellspace.ru/matches/#breadcrumb",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": "Главная",
                        "item": "https://data.hellspace.ru/"
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "name": "Киберспортивные матчи",
                        "item": "https://data.hellspace.ru/matches/"
                    }
                ]
            }
        ]
    }
    </script>

    <!-- Микроразметка для каждого матча (будет добавлена динамически) -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1.1em;
            opacity: 0.9;
            margin-top: 5px;
        }

        .date {
            font-size: 1.1em;
            opacity: 0.9;
            margin-top: 10px;
            font-weight: 500;
        }

        .nav {
            background: #f8f9fa;
            padding: 15px;
            display: flex;
            justify-content: center;
            gap: 15px;
            border-bottom: 1px solid #e0e0e0;
            flex-wrap: wrap;
        }

        .nav-btn {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
            cursor: pointer;
            background: white;
            color: #667eea;
            border: 1px solid #667eea;
            font-size: 1em;
        }

        .nav-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .nav-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .matches {
            padding: 30px;
            min-height: 500px;
        }

        .match-card {
            background: white;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .match-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .match-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .tournament {
            font-weight: 600;
            color: #667eea;
            margin-bottom: 5px;
            font-size: 1.1em;
        }

        .league {
            font-size: 0.9em;
            color: #666;
        }

        .match-content {
            padding: 20px;
        }

        .teams {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .team {
            flex: 1;
            text-align: center;
            min-width: 120px;
        }

        .team-name {
            font-size: 1.3em;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .vs {
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
            padding: 0 15px;
        }

        .match-info {
            text-align: center;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
            color: #666;
            font-size: 0.9em;
        }

        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
            margin-top: 10px;
        }

        .status-running {
            background: #4caf50;
            color: white;
        }

        .status-finished {
            background: #9e9e9e;
            color: white;
        }

        .status-not_started {
            background: #ff9800;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state p {
            font-size: 1.2em;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .teams {
                flex-direction: column;
            }

            .vs {
                margin: 10px 0;
            }

            h1 {
                font-size: 1.8em;
            }

            .nav {
                flex-direction: column;
            }

            .nav-btn {
                text-align: center;
            }

            .matches {
                padding: 20px;
            }
        }

        /* Адаптация для печати */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .nav {
                display: none;
            }
            .match-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🎮 Киберспортивные матчи</h1>
            <div class="subtitle">Актуальное расписание и результаты турниров</div>
            <div class="date" id="current-date"></div>
        </header>

        <div class="nav">
            <button class="nav-btn" data-period="yesterday" aria-label="Матчи за вчерашний день">📅 Вчера</button>
            <button class="nav-btn active" data-period="today" aria-label="Матчи на сегодня">🎮 Сегодня</button>
            <button class="nav-btn" data-period="tomorrow" aria-label="Матчи на завтрашний день">⏰ Завтра</button>
        </div>

        <div class="matches" id="matches-container">
            <div style="text-align: center; padding: 40px;">
                <div>Загрузка матчей...</div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        const matchesData = {"yesterday": {"name": "вчера", "date": "01 April 2026", "matches": [{"name": "Round 1: InC vs TA", "begin_at": "2026-04-01T00:18:04Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "finished", "results": [{"team_id": 130401, "score": 1}, {"team_id": 135230, "score": 2}], "team1": "InControl", "team2": "Team Aether"}, {"name": "Upper bracket semifinal 2: MYV.GC vs NSB", "begin_at": "2026-04-01T00:31:13Z", "league": "VCT", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 136616, "score": 2}, {"team_id": 136619, "score": 1}], "team1": "MYVRA GC", "team2": "No Sweat Blossom"}, {"name": "FURIA vs NIP", "begin_at": "2026-04-01T00:47:43Z", "league": "South America League", "tournament": "Group B", "status": "finished", "results": [{"team_id": 127596, "score": 1}, {"team_id": 126934, "score": 0}], "team1": "FURIA Esports", "team2": "Ninjas in Pyjamas"}, {"name": "Upper bracket quarterfinal 3: O49 vs BOSS", "begin_at": "2026-04-01T02:12:28Z", "league": "PGL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 137148, "score": 1}, {"team_id": 133907, "score": 2}], "team1": "Outfit 49", "team2": "BOSS"}, {"name": "Round 1: REGAIN vs GK", "begin_at": "2026-04-01T02:19:13Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "finished", "results": [{"team_id": 133997, "score": 2}, {"team_id": 138422, "score": 0}], "team1": "regain", "team2": "girl kissers"}, {"name": "Upper bracket quarterfinal 4: LAG vs BA 2", "begin_at": "2026-04-01T02:21:33Z", "league": "PGL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 132366, "score": 2}, {"team_id": 138425, "score": 0}], "team1": "LAG Gaming", "team2": "BA 2"}, {"name": "Upper bracket quarterfinal 1: FLY vs UR", "begin_at": "2026-04-01T03:13:06Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 134746, "score": 2}, {"team_id": 136321, "score": 0}], "team1": "FlyQuest", "team2": "Unsettled Resentment"}, {"name": "Upper bracket quarterfinal 2: RA vs CW", "begin_at": "2026-04-01T03:37:52Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 130329, "score": 1}, {"team_id": 134264, "score": 2}], "team1": "Rare Atom", "team2": "Chinggis Warriors"}, {"name": "Lower bracket final: Abyssal vs 11mins", "begin_at": "2026-04-01T05:09:15Z", "league": "PGL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 138092, "score": 2}, {"team_id": 138428, "score": 0}], "team1": "Abyssal", "team2": "11mins"}, {"name": "Upper bracket quarterfinal 3: TYLOO vs SFE", "begin_at": "2026-04-01T06:29:34Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 3248, "score": 0}, {"team_id": 135428, "score": 2}], "team1": "TYLOO", "team2": "SemperFi Esports"}, {"name": "Upper bracket quarterfinal 1: RIG vs AGL", "begin_at": "2026-04-01T07:09:18Z", "league": "VCL", "tournament": "Phase 2", "status": "finished", "results": [{"team_id": 130599, "score": 0}, {"team_id": 138025, "score": 2}], "team1": "REIGNITE FOXX", "team2": "AGELITE"}, {"name": "Upper bracket quarterfinal 4: THE vs XDM", "begin_at": "2026-04-01T07:15:00Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 133900, "score": 2}, {"team_id": 137121, "score": 0}], "team1": "The Huns Esports", "team2": "TEAM XDM"}, {"name": "Elimination match: Chaos Gaming vs LB", "begin_at": "2026-04-01T08:00:02Z", "league": "Yuqilin", "tournament": "Group A", "status": "finished", "results": [{"team_id": 138241, "score": 0}, {"team_id": 137353, "score": 2}], "team1": "Chaos Gaming", "team2": "Last Bullet"}, {"name": "Quarterfinal 2: KOL vs NTR", "begin_at": "2026-04-01T08:03:00Z", "league": "NODWIN Clutch Series", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 137112, "score": 0}, {"team_id": 135673, "score": 2}], "team1": "KOLESIE", "team2": "Nuclear TigeRES"}, {"name": "Round 2: MZP vs ENCE.A", "begin_at": "2026-04-01T08:03:41Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "finished", "results": [{"team_id": 129440, "score": 2}, {"team_id": 131389, "score": 0}], "team1": "Metizport", "team2": "ENCE Academy"}, {"name": "Round of 16 match 5: ex-RUBY vs Lavked", "begin_at": "2026-04-01T08:03:43Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 137932, "score": 0}, {"team_id": 138370, "score": 2}], "team1": "ex-RUBY", "team2": "Lavked"}, {"name": "Upper bracket quarterfinal 1: B8 vs Falcons Force", "begin_at": "2026-04-01T08:04:39Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 129381, "score": 2}, {"team_id": 137508, "score": 0}], "team1": "B8", "team2": "Falcons Force"}, {"name": "HLE vs BRO", "begin_at": "2026-04-01T08:04:44Z", "league": "LCK", "tournament": "Rounds 1-2", "status": "finished", "results": [{"team_id": 2883, "score": 2}, {"team_id": 128218, "score": 0}], "team1": "Hanwha Life Esports", "team2": "HANJIN BRION"}, {"name": "Upper bracket quarterfinal 3: AM vs AAB", "begin_at": "2026-04-01T08:04:44Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 136817, "score": 1}, {"team_id": 128394, "score": 2}], "team1": "AM Gaming", "team2": "AaB Esport"}, {"name": "Upper bracket quarterfinal 4: BST vs PHA", "begin_at": "2026-04-01T08:04:50Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 132800, "score": 2}, {"team_id": 136560, "score": 0}], "team1": "BESTIA", "team2": "Phantom"}, {"name": "Lower bracket round 1 match 1: WW vs ILWL", "begin_at": "2026-04-01T08:05:04Z", "league": "PGL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 135497, "score": 2}, {"team_id": 137511, "score": 1}], "team1": "WW Team", "team2": "illwill"}, {"name": "KSM vs YN", "begin_at": "2026-04-01T08:07:05Z", "league": "United21", "tournament": "Group C", "status": "finished", "results": [{"team_id": 130733, "score": 1}, {"team_id": 128327, "score": 2}], "team1": "KUUSAMO.gg", "team2": "Young Ninjas"}, {"name": "Upper bracket quarterfinal 2: 3DMAX vs WAZ", "begin_at": "2026-04-01T08:07:37Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 3318, "score": 2}, {"team_id": 137950, "score": 0}], "team1": "3DMAX", "team2": "WAZABI"}, {"name": "Upper bracket quarterfinal 1: OSG vs DRX.A", "begin_at": "2026-04-01T08:12:08Z", "league": "VCL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 137113, "score": 2}, {"team_id": 131960, "score": 0}], "team1": "ONSIDE GAMING", "team2": "DRX Academy"}, {"name": "Grand final: GZ vs Abyssal", "begin_at": "2026-04-01T08:14:18Z", "league": "PGL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 125873, "score": 2}, {"team_id": 138092, "score": 1}], "team1": "Ground Zero", "team2": "Abyssal"}, {"name": "JDG vs FPX", "begin_at": "2026-04-01T09:08:30Z", "league": "VCT", "tournament": "Group Alpha", "status": "finished", "results": [{"team_id": 134454, "score": 2}, {"team_id": 128540, "score": 1}], "team1": "JD Gaming", "team2": "FunPlus Phoenix"}, {"name": "S8UL vs AST", "begin_at": "2026-04-01T09:34:39Z", "league": "VCL", "tournament": "Group Stage", "status": "finished", "results": [{"team_id": 136635, "score": 2}, {"team_id": 135605, "score": 0}], "team1": "S8UL Esports", "team2": "Asterisk"}, {"name": "Upper bracket quarterfinal 2: INS vs RC", "begin_at": "2026-04-01T09:52:54Z", "league": "VCL", "tournament": "Phase 2", "status": "finished", "results": [{"team_id": 129280, "score": 1}, {"team_id": 129281, "score": 2}], "team1": "Insomnia", "team2": "REJECT"}, {"name": "Lower bracket final: CW vs THE", "begin_at": "2026-04-01T09:57:15Z", "league": "PGL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 134264, "score": 0}, {"team_id": 133900, "score": 2}], "team1": "Chinggis Warriors", "team2": "The Huns Esports"}, {"name": "T1 vs KT", "begin_at": "2026-04-01T10:17:59Z", "league": "LCK", "tournament": "Rounds 1-2", "status": "finished", "results": [{"team_id": 126061, "score": 0}, {"team_id": 63, "score": 2}], "team1": "T1", "team2": "KT Rolster"}, {"name": "Upper Bracket Quarterfinal 1: G2 vs NEM", "begin_at": "2026-04-01T10:19:36Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 3210, "score": 2}, {"team_id": 137289, "score": 0}], "team1": "G2", "team2": "Team Nemesis"}, {"name": "Elimination match: JS vs BP", "begin_at": "2026-04-01T10:38:21Z", "league": "Yuqilin", "tournament": "Group B", "status": "finished", "results": [{"team_id": 136330, "score": 2}, {"team_id": 135162, "score": 1}], "team1": "Just Swing", "team2": "Boring Players"}, {"name": "Lower bracket quarterfinal 2: JDG vs WB", "begin_at": "2026-04-01T10:38:43Z", "league": "King Pro League", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 135058, "score": 1}, {"team_id": 129046, "score": 4}], "team1": "JD Gaming", "team2": "Weibo Gaming"}, {"name": "Upper bracket quarterfinal 2: GEN.A vs ART", "begin_at": "2026-04-01T10:41:55Z", "league": "VCL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 136356, "score": 2}, {"team_id": 138143, "score": 0}], "team1": "Gen.G Global Academy", "team2": "ARETE"}, {"name": "INF vs BRUTE", "begin_at": "2026-04-01T10:51:03Z", "league": "United21", "tournament": "Group C", "status": "finished", "results": [{"team_id": 132795, "score": 0}, {"team_id": 126624, "score": 2}], "team1": "INFURITY Gaming", "team2": "Brute"}, {"name": "Quarterfinal 3: ECS vs JS", "begin_at": "2026-04-01T11:01:27Z", "league": "NODWIN Clutch Series", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 129856, "score": 1}, {"team_id": 134188, "score": 2}], "team1": "ECSTATIC", "team2": "Johnny Speeds"}, {"name": "Round of 16 match 6: G1 vs URSA", "begin_at": "2026-04-01T11:01:54Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 128519, "score": 0}, {"team_id": 136900, "score": 2}], "team1": "GenOne", "team2": "Ursa"}, {"name": "Lower bracket round 1 match 1: Falcons Force vs WAZ", "begin_at": "2026-04-01T11:03:11Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 137508, "score": 2}, {"team_id": 137950, "score": 1}], "team1": "Falcons Force", "team2": "WAZABI"}, {"name": "Lower bracket final: LEGION vs DEPO", "begin_at": "2026-04-01T11:05:24Z", "league": "PGL", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 137344, "score": 0}, {"team_id": 135915, "score": 2}], "team1": "Legion", "team2": "DEPO"}, {"name": "Round 2: STA vs QWE", "begin_at": "2026-04-01T11:07:36Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "finished", "results": [{"team_id": 137861, "score": 2}, {"team_id": 137488, "score": 1}], "team1": "STATE", "team2": "QWENTRY"}, {"name": "Lower bracket round 1 match 2: 100T vs HOTU", "begin_at": "2026-04-01T11:25:34Z", "league": "PGL", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 126452, "score": 1}, {"team_id": 130569, "score": 1}], "team1": "100 Thieves", "team2": "HOTU"}, {"name": "Lower bracket round 1 match 2: PHA vs AM", "begin_at": "2026-04-01T11:37:27Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 136560, "score": 1}, {"team_id": 136817, "score": 1}], "team1": "Phantom", "team2": "AM Gaming"}, {"name": "Upper bracket semifinal 2: BST vs AAB", "begin_at": "2026-04-01T11:40:19Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "finished", "results": [{"team_id": 132800, "score": 2}, {"team_id": 128394, "score": 0}], "team1": "BESTIA", "team2": "AaB Esport"}, {"name": "LSE vs GDR", "begin_at": "2026-04-01T11:48:14Z", "league": "VCL", "tournament": "Group Stage", "status": "finished", "results": [{"team_id": 138298, "score": 0}, {"team_id": 131914, "score": 2}], "team1": "Leosun Esports", "team2": "Gods Reign"}, {"name": "Upper Bracket Quarterfinal 2: HERO vs BB", "begin_at": "2026-04-01T12:09:47Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 3246, "score": 1}, {"team_id": 133458, "score": 1}], "team1": "Heroic", "team2": "BetBoom Team"}, {"name": "DRG vs XLG", "begin_at": "2026-04-01T12:25:33Z", "league": "VCT", "tournament": "Group Omega", "status": "finished", "results": [{"team_id": 133279, "score": 0}, {"team_id": 135470, "score": 2}], "team1": "Dragon Ranger Gaming", "team2": "XLG Gaming"}, {"name": "Grand final: NEXVOID vs THE", "begin_at": "2026-04-01T12:57:10Z", "league": "PGL", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 138151, "score": 0}, {"team_id": 133900, "score": 0}], "team1": "NEXVOID", "team2": "The Huns Esports"}, {"name": "Round 4: KSM vs ex-PeeP", "begin_at": "2026-04-01T13:02:04Z", "league": "Exort Series", "tournament": "Main Stage", "status": "running", "results": [{"team_id": 130733, "score": 0}, {"team_id": 138055, "score": 1}], "team1": "KUUSAMO.gg", "team2": "ex-PeeP"}, {"name": "Lower bracket quarterfinal 2: SASHI vs PSSN.UA", "begin_at": "2026-04-01T13:02:18Z", "league": "DraculaN", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 131010, "score": 0}, {"team_id": 133686, "score": 1}], "team1": "Sashi Esport", "team2": "Passion UA"}, {"name": "Lower bracket round 2 match 7: RE vs TNT", "begin_at": "2026-04-01T13:02:37Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 132927, "score": 0}, {"team_id": 137659, "score": 1}], "team1": "Rune Eaters", "team2": "TNT"}, {"name": "Lower bracket round 2 match 1: YNG vs LILMIX", "begin_at": "2026-04-01T13:03:46Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 137360, "score": 1}, {"team_id": 126417, "score": 0}], "team1": "yngods", "team2": "Lilmix"}, {"name": "Lower bracket round 2 match 8: PGE vs AHK", "begin_at": "2026-04-01T13:04:35Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 134528, "score": 1}, {"team_id": 136610, "score": 0}], "team1": "Pigeons", "team2": "AKA HERO KAJO"}, {"name": "Lower bracket round 2 match 3: GRIND vs BIG.E", "begin_at": "2026-04-01T13:05:05Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 132412, "score": 1}, {"team_id": 131162, "score": 0}], "team1": "Grindas", "team2": "BIG EQUIPA"}, {"name": "Lower bracket quarterfinal 1: AUR vs ALL", "begin_at": "2026-04-01T13:05:09Z", "league": "DraculaN", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 131505, "score": 1}, {"team_id": 133725, "score": 0}], "team1": "Aurora Gaming", "team2": "Alliance"}, {"name": "Lower bracket round 2 match 4:  CSDIILIT vs m1x", "begin_at": "2026-04-01T13:05:20Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 137251, "score": 1}, {"team_id": 126232, "score": 0}], "team1": " CSDIILIT", "team2": "m1x"}, {"name": "Lower bracket round 2 match 6: BL vs DNT", "begin_at": "2026-04-01T13:07:03Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 132679, "score": 1}, {"team_id": 135981, "score": 0}], "team1": "brazylijski luz", "team2": "Donstu Esports"}, {"name": "MARS vs GLS", "begin_at": "2026-04-01T13:26:00Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group A", "status": "running", "results": [{"team_id": 136318, "score": 0}, {"team_id": 134355, "score": 1}], "team1": "Marsborne", "team2": "Galorys"}, {"name": "paiN vs ALKA", "begin_at": "2026-04-01T13:26:42Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group A", "status": "running", "results": [{"team_id": 125751, "score": 1}, {"team_id": 138276, "score": 0}], "team1": "paiN", "team2": "ALKA"}, {"name": "Grand final: HH vs DEPO", "begin_at": "2026-04-01T13:51:56Z", "league": "PGL", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 138283, "score": 0}, {"team_id": 135915, "score": 0}], "team1": "Haunted House", "team2": "DEPO"}, {"name": "Round 4: Keyd vs paiN.A", "begin_at": "2026-04-01T14:00:00Z", "league": "BetBoom Storm", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 3225, "score": 0}, {"team_id": 131849, "score": 0}], "team1": "Keyd", "team2": "paiN Academy"}, {"name": "Upper bracket semifinal 1: B8 vs 3DMAX", "begin_at": "2026-04-01T14:02:29Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 129381, "score": 0}, {"team_id": 3318, "score": 0}], "team1": "B8", "team2": "3DMAX"}, {"name": "Round 2: ASTR vs RUST", "begin_at": "2026-04-01T14:08:36Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "running", "results": [{"team_id": 137440, "score": 0}, {"team_id": 134815, "score": 0}], "team1": "ASTRAL", "team2": "RUSTEC"}, {"name": "Round of 16 match 7: OG vs ALGO", "begin_at": "2026-04-01T14:09:04Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "running", "results": [{"team_id": 126584, "score": 0}, {"team_id": 136539, "score": 0}], "team1": "OG", "team2": "ALGO Esports"}, {"name": "Upper bracket semifinal 1: K27 vs Lavked", "begin_at": "2026-04-01T14:30:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135298, "score": 0}, {"team_id": 138370, "score": 0}], "team1": "K27", "team2": "Lavked"}, {"name": "Quarterfinal 1: ILWL vs AM", "begin_at": "2026-04-01T14:30:00Z", "league": "NODWIN Clutch Series", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137511, "score": 0}, {"team_id": 136817, "score": 0}], "team1": "illwill", "team2": "AM Gaming"}, {"name": "AE vs FSK", "begin_at": "2026-04-01T15:00:00Z", "league": "Rift Legends", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 132925, "score": 0}, {"team_id": 130113, "score": 0}], "team1": "Anonymo Esports", "team2": "Forsaken"}, {"name": "USE vs BIG", "begin_at": "2026-04-01T15:00:00Z", "league": "Prime League 1st Division", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 126832, "score": 0}, {"team_id": 125905, "score": 0}], "team1": "Unicorns Of Love Sexy Edition", "team2": "BIG"}, {"name": "Upper Bracket Quarterfinal 3: GL vs 9INE", "begin_at": "2026-04-01T15:00:00Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 125847, "score": 0}, {"team_id": 126408, "score": 0}], "team1": "GamerLegion", "team2": "9INE"}, {"name": "FNC vs EF", "begin_at": "2026-04-01T15:00:00Z", "league": "VCT", "tournament": "Group Omega", "status": "not_started", "results": [{"team_id": 128537, "score": 0}, {"team_id": 129662, "score": 0}], "team1": "Fnatic", "team2": "Eternal Fire"}, {"name": "Round 4: Y.TigeRES vs RGG", "begin_at": "2026-04-01T15:30:00Z", "league": "Exort Series", "tournament": "Main Stage", "status": "not_started", "results": [{"team_id": 137581, "score": 0}, {"team_id": 132459, "score": 0}], "team1": "Young TigeRES", "team2": "ROUNDS"}, {"name": "CG vs SHE", "begin_at": "2026-04-01T16:00:00Z", "league": "LIT", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 136722, "score": 0}, {"team_id": 138434, "score": 0}], "team1": "Colossal Gaming", "team2": "StoneHenge Esports"}, {"name": "Elimination match: TBD vs TBD", "begin_at": "2026-04-01T16:00:00Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Winners match: TBD vs TBD", "begin_at": "2026-04-01T16:00:00Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "SGE vs ES", "begin_at": "2026-04-01T16:00:00Z", "league": "Prime League 1st Division", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 132017, "score": 0}, {"team_id": 130010, "score": 0}], "team1": "Eintracht Frankfurt", "team2": "Eintracht Spandau"}, {"name": "Lower bracket round 1 match 2: GH vs RED.A", "begin_at": "2026-04-01T16:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135580, "score": 0}, {"team_id": 135505, "score": 0}], "team1": "Game Hunters", "team2": "RED Canids Academy"}, {"name": "Lower bracket semifinal: TBD vs TBD", "begin_at": "2026-04-01T16:00:00Z", "league": "DraculaN", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket final: M80 vs MNTE", "begin_at": "2026-04-01T16:00:00Z", "league": "DraculaN", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 133435, "score": 0}, {"team_id": 131441, "score": 0}], "team1": "M80", "team2": "Monte"}, {"name": "TTS vs EKO", "begin_at": "2026-04-01T17:00:00Z", "league": "LIT", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 138418, "score": 0}, {"team_id": 134123, "score": 0}], "team1": "TITANS", "team2": "EKO Esports"}, {"name": "Upper bracket round 3 match 8: HERO.A vs TNC", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136815, "score": 0}, {"team_id": 137416, "score": 0}], "team1": "HEROIC Academy", "team2": "TNC"}, {"name": "Upper bracket round 3 match 7: Just Players vs URSA", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138406, "score": 0}, {"team_id": 136900, "score": 0}], "team1": "Just Players", "team2": "Ursa"}, {"name": "Upper bracket round 3 match 6: TLR vs QWE", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 130590, "score": 0}, {"team_id": 137488, "score": 0}], "team1": "The Last Resort", "team2": "QWENTRY"}, {"name": "Upper bracket round 3 match 5: G2.A vs eLITenergy", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135321, "score": 0}, {"team_id": 137660, "score": 0}], "team1": "G2 Ares", "team2": "eLITenergy"}, {"name": "Upper bracket round 3 match 4: ENCE.A vs QUA", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 131389, "score": 0}, {"team_id": 130570, "score": 0}], "team1": "ENCE Academy", "team2": "QUAZAR"}, {"name": "Upper bracket round 3 match 3: Atreides vs UNiTY", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138026, "score": 0}, {"team_id": 133063, "score": 0}], "team1": "Atreides", "team2": "UNiTY esports"}, {"name": "Upper bracket round 3 match 2: RUST vs MANA", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134815, "score": 0}, {"team_id": 137080, "score": 0}], "team1": "RUSTEC", "team2": "MANA eSports"}, {"name": "Upper bracket round 3 match 1: JS vs 8S", "begin_at": "2026-04-01T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134188, "score": 0}, {"team_id": 135669, "score": 0}], "team1": "Johnny Speeds", "team2": "8Sins"}, {"name": "G2N vs TOG", "begin_at": "2026-04-01T17:00:00Z", "league": "Prime League 1st Division", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 137945, "score": 0}, {"team_id": 133759, "score": 0}], "team1": "G2 NORD", "team2": "TeamOrangeGaming"}, {"name": "Round 4: PLS vs CRASH", "begin_at": "2026-04-01T17:00:00Z", "league": "BetBoom Storm", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 131161, "score": 0}, {"team_id": 137141, "score": 0}], "team1": "Players", "team2": "Crashers"}, {"name": "Round 2: MINLATE vs TNC", "begin_at": "2026-04-01T17:00:00Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 136826, "score": 0}, {"team_id": 137416, "score": 0}], "team1": "MINLATE", "team2": "TNC"}, {"name": "Lower bracket round 1 match 1: DS vs MIBR.A", "begin_at": "2026-04-01T17:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137421, "score": 0}, {"team_id": 129800, "score": 0}], "team1": "DashSkins", "team2": "MIBR Academy"}, {"name": "Upper bracket semifinal 2: MGC vs ACROBATS", "begin_at": "2026-04-01T17:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137739, "score": 0}, {"team_id": 138424, "score": 0}], "team1": "magic", "team2": "ACROBATS"}, {"name": "Round of 16 match 8: ESC vs Leo", "begin_at": "2026-04-01T17:00:00Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 3266, "score": 0}, {"team_id": 133269, "score": 0}], "team1": "ESC Gaming", "team2": "Leo Team"}, {"name": "Quarterfinal 4: NEMI vs NEM", "begin_at": "2026-04-01T17:00:00Z", "league": "NODWIN Clutch Series", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 124522, "score": 0}, {"team_id": 137289, "score": 0}], "team1": "Nemiga", "team2": "Team Nemesis"}, {"name": "GLR vs BCE", "begin_at": "2026-04-01T17:30:00Z", "league": "Rift Legends", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 133461, "score": 0}, {"team_id": 137195, "score": 0}], "team1": "GLORE", "team2": "Barcząca Esports"}, {"name": "Upper Bracket Quarterfinal 4: M8 vs NIP", "begin_at": "2026-04-01T17:30:00Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137296, "score": 0}, {"team_id": 3218, "score": 0}], "team1": "Gentle Mates", "team2": "NIP"}, {"name": "ZENA vs AE", "begin_at": "2026-04-01T18:00:00Z", "league": "LIT", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 136336, "score": 0}, {"team_id": 138435, "score": 0}], "team1": "Zena Esports", "team2": "Aeterna Esports"}, {"name": "1WIN vs YeS", "begin_at": "2026-04-01T18:00:00Z", "league": "PREMIER SERIES", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 134536, "score": 0}, {"team_id": 1931, "score": 0}], "team1": "1win", "team2": "Yellow Submarine"}, {"name": "Lower bracket quarterfinal 2: TBD vs TBD", "begin_at": "2026-04-01T18:00:00Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 1: Falcons Force vs AAB", "begin_at": "2026-04-01T18:00:00Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137508, "score": 0}, {"team_id": 128394, "score": 0}], "team1": "Falcons Force", "team2": "AaB Esport"}, {"name": "VFB vs ROSS", "begin_at": "2026-04-01T18:00:00Z", "league": "Prime League 1st Division", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 137064, "score": 0}, {"team_id": 135653, "score": 0}], "team1": "VfB eSports", "team2": "ROSSMANN Centaurs"}]}, "today": {"name": "сегодня", "date": "02 April 2026", "matches": [{"name": "Round 1: LAG vs EMP", "begin_at": "2026-04-02T00:00:00Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 132366, "score": 0}, {"team_id": 138421, "score": 0}], "team1": "LAG Gaming", "team2": "EMPIRE"}, {"name": "7REX vs NERD", "begin_at": "2026-04-02T00:00:00Z", "league": "Circuito Desafiante", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 138384, "score": 0}, {"team_id": 138386, "score": 0}], "team1": "7REX", "team2": "Ei Nerd Esports"}, {"name": "WCG vs OL", "begin_at": "2026-04-02T00:00:00Z", "league": "North America League", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 126938, "score": 0}, {"team_id": 135499, "score": 0}], "team1": "Wildcard Gaming", "team2": "Outlast"}, {"name": "Quarterfinals match 1: RNX vs VER", "begin_at": "2026-04-02T01:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137156, "score": 0}, {"team_id": 137292, "score": 0}], "team1": "REKONIX", "team2": "Veroja"}, {"name": "Round 4: MAG vs MW", "begin_at": "2026-04-02T01:00:00Z", "league": "BetBoom Storm", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 136596, "score": 0}, {"team_id": 138086, "score": 0}], "team1": "MAGICOS", "team2": "METANOIA WOLVES"}, {"name": "Quarterfinal 1: VG vs CD", "begin_at": "2026-04-02T02:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 1676, "score": 0}, {"team_id": 137529, "score": 0}], "team1": "Vici Gaming", "team2": "Cloud Dawning"}, {"name": "Round 1: ex-SportsBetExpert vs Reign Above", "begin_at": "2026-04-02T02:00:00Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 138414, "score": 0}, {"team_id": 137350, "score": 0}], "team1": "ex-SportsBetExpert", "team2": "Reign Above"}, {"name": "Upper bracket semifinal 2: LAG vs BOSS", "begin_at": "2026-04-02T02:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 132366, "score": 0}, {"team_id": 133907, "score": 0}], "team1": "LAG Gaming", "team2": "BOSS"}, {"name": "Upper bracket semifinal 1: FC vs FV", "begin_at": "2026-04-02T02:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136002, "score": 0}, {"team_id": 138044, "score": 0}], "team1": "Fisher College", "team2": "FarmVille"}, {"name": "Lower bracket round 1 match 1: UR vs TYLOO", "begin_at": "2026-04-02T03:00:00Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136321, "score": 0}, {"team_id": 3248, "score": 0}], "team1": "Unsettled Resentment", "team2": "TYLOO"}, {"name": "Upper bracket semifinal 1: FLY vs SFE", "begin_at": "2026-04-02T03:00:00Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134746, "score": 0}, {"team_id": 135428, "score": 0}], "team1": "FlyQuest", "team2": "SemperFi Esports"}, {"name": "Quarterfinals match 2: XctN vs IVO", "begin_at": "2026-04-02T04:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 1660, "score": 0}, {"team_id": 135546, "score": 0}], "team1": "Execration", "team2": "Ivory"}, {"name": "Quarterfinal 2: Roar vs Mideng Dreamer", "begin_at": "2026-04-02T05:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136932, "score": 0}, {"team_id": 138433, "score": 0}], "team1": "Roar Gaming", "team2": "Mideng Dreamer"}, {"name": "GEN.GA vs BRO", "begin_at": "2026-04-02T05:00:00Z", "league": "LCK Challengers League", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 128346, "score": 0}, {"team_id": 128345, "score": 0}], "team1": "Gen.G Global Academy", "team2": "HANJIN BRION Challengers"}, {"name": "KRX.C vs KT.C", "begin_at": "2026-04-02T05:00:00Z", "league": "LCK Challengers League", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 128344, "score": 0}, {"team_id": 128348, "score": 0}], "team1": "Kiwoom DRX Challengers", "team2": "KT Rolster Challengers"}, {"name": "Lower bracket round 1 match 2: RA vs XDM", "begin_at": "2026-04-02T06:00:00Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 130329, "score": 0}, {"team_id": 137121, "score": 0}], "team1": "Rare Atom", "team2": "TEAM XDM"}, {"name": "Upper bracket semifinal 2: CW vs THE", "begin_at": "2026-04-02T06:00:00Z", "league": "GangKui Cup", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134264, "score": 0}, {"team_id": 133900, "score": 0}], "team1": "Chinggis Warriors", "team2": "The Huns Esports"}, {"name": "1WIN vs JUMBO", "begin_at": "2026-04-02T06:00:00Z", "league": "CIS LAN Championship", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 126944, "score": 0}, {"team_id": 137356, "score": 0}], "team1": "1WIN", "team2": "JUMBO TEAM"}, {"name": "Quarterfinals match 3: Nem vs PlayTime", "begin_at": "2026-04-02T07:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136650, "score": 0}, {"team_id": 137885, "score": 0}], "team1": "Team Nemesis", "team2": "PlayTime"}, {"name": "Upper bracket quarterfinal 3: FL vs WEC C", "begin_at": "2026-04-02T07:00:00Z", "league": "VCL", "tournament": "Phase 2", "status": "not_started", "results": [{"team_id": 129277, "score": 0}, {"team_id": 138294, "score": 0}], "team1": "Fennel", "team2": "WEC C"}, {"name": "Quarterfinal 1: AUR vs TBD", "begin_at": "2026-04-02T08:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 133882, "score": 0}], "team1": "Aurora", "team2": "TBD"}, {"name": "Quarterfinal 3: Xtreme vs CR", "begin_at": "2026-04-02T08:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 128329, "score": 0}, {"team_id": 137428, "score": 0}], "team1": "Xtreme Gaming", "team2": "Cloud Rising"}, {"name": "Decider match: CTG vs LB", "begin_at": "2026-04-02T08:00:00Z", "league": "Yuqilin", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 135164, "score": 0}, {"team_id": 137353, "score": 0}], "team1": "Change The Game", "team2": "Last Bullet"}, {"name": "MISA vs PRE", "begin_at": "2026-04-02T08:00:00Z", "league": "United21", "tournament": "Group D", "status": "not_started", "results": [{"team_id": 137075, "score": 0}, {"team_id": 136846, "score": 0}], "team1": "Misa Esports", "team2": "Prestige"}, {"name": "Upper bracket semifinal 1: DK vs OSG", "begin_at": "2026-04-02T08:00:00Z", "league": "VCL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 132691, "score": 0}, {"team_id": 137113, "score": 0}], "team1": "Dplus", "team2": "ONSIDE GAMING"}, {"name": "Lower bracket semifinal: TBD vs TBD", "begin_at": "2026-04-02T08:00:00Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "DK vs NS", "begin_at": "2026-04-02T08:00:00Z", "league": "LCK", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 132531, "score": 0}, {"team_id": 128217, "score": 0}], "team1": "Dplus KIA", "team2": "Nongshim Red Force"}, {"name": "Round 3: TBD vs TBD", "begin_at": "2026-04-02T08:00:00Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 1: WW vs TBD", "begin_at": "2026-04-02T08:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135497, "score": 0}], "team1": "WW Team", "team2": "TBD"}, {"name": "Elimination match: LILMIX vs RE", "begin_at": "2026-04-02T08:00:00Z", "league": "European Pro League", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 126417, "score": 0}, {"team_id": 132927, "score": 0}], "team1": "Lilmix", "team2": "Rune Eaters"}, {"name": "Quarterfinal 1: Lavked vs TBD", "begin_at": "2026-04-02T08:00:00Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138370, "score": 0}], "team1": "Lavked", "team2": "TBD"}, {"name": "Semifinal 1: NTR vs TBD", "begin_at": "2026-04-02T08:00:00Z", "league": "NODWIN Clutch Series", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135673, "score": 0}], "team1": "Nuclear TigeRES", "team2": "TBD"}, {"name": "Elimination match: NVQ vs TBD", "begin_at": "2026-04-02T09:00:00Z", "league": "CIS LAN Championship", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 136577, "score": 0}], "team1": "Team Novaq", "team2": "TBD"}, {"name": "Winners match: K27 vs TBD", "begin_at": "2026-04-02T09:00:00Z", "league": "CIS LAN Championship", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 135298, "score": 0}], "team1": "K27", "team2": "TBD"}, {"name": "WOL vs TE", "begin_at": "2026-04-02T09:00:00Z", "league": "VCT", "tournament": "Group Omega", "status": "not_started", "results": [{"team_id": 134335, "score": 0}, {"team_id": 133380, "score": 0}], "team1": "Wolves Esports", "team2": "Trace Esports"}, {"name": "GAM vs FPL", "begin_at": "2026-04-02T09:00:00Z", "league": "Arena of Glory", "tournament": "Group Stage 1", "status": "not_started", "results": [{"team_id": 138069, "score": 0}, {"team_id": 136576, "score": 0}], "team1": "GAM Esports", "team2": "FPT Polytechnic"}, {"name": "Quarterfinals match 4: GLYPH vs KukuysV3", "begin_at": "2026-04-02T10:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138168, "score": 0}, {"team_id": 138432, "score": 0}], "team1": "GLYPH", "team2": "KukuysV3"}, {"name": "Upper bracket quarterfinal 4: RDL vs MRG", "begin_at": "2026-04-02T10:00:00Z", "league": "VCL", "tournament": "Phase 2", "status": "not_started", "results": [{"team_id": 134334, "score": 0}, {"team_id": 133029, "score": 0}], "team1": "Riddle", "team2": "Murash"}, {"name": "Upper bracket round 1: BBBMBCBS vs Time Waves", "begin_at": "2026-04-02T10:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 128927, "score": 0}, {"team_id": 137596, "score": 0}], "team1": "BBBMBCBS", "team2": "Time Waves"}, {"name": "Upper bracket semifinal 2: T1.A vs GEN.A", "begin_at": "2026-04-02T10:00:00Z", "league": "VCL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136381, "score": 0}, {"team_id": 136356, "score": 0}], "team1": "T1 Academy", "team2": "Gen.G Global Academy"}, {"name": "KRX vs DNS", "begin_at": "2026-04-02T10:00:00Z", "league": "LCK", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 126370, "score": 0}, {"team_id": 136063, "score": 0}], "team1": "Kiwoom DRX", "team2": "DN SOOPers"}, {"name": "Lower Bracket Round 1 Match 1: NEM vs TBD", "begin_at": "2026-04-02T10:00:00Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137289, "score": 0}], "team1": "Team Nemesis", "team2": "TBD"}, {"name": "Decider match: RA vs JS", "begin_at": "2026-04-02T10:30:00Z", "league": "Yuqilin", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 130329, "score": 0}, {"team_id": 136330, "score": 0}], "team1": "Rare Atom", "team2": "Just Swing"}, {"name": "AAB vs INF", "begin_at": "2026-04-02T10:30:00Z", "league": "United21", "tournament": "Group D", "status": "not_started", "results": [{"team_id": 128394, "score": 0}, {"team_id": 127976, "score": 0}], "team1": "AaB Esport", "team2": "Infinite"}, {"name": "Lower bracket quarterfinal 1: KSG vs DYG", "begin_at": "2026-04-02T10:30:00Z", "league": "King Pro League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 129036, "score": 0}, {"team_id": 129031, "score": 0}], "team1": "Kuaishou Gaming", "team2": "Douyu Gaming"}, {"name": "Winners match: MEGO vs URSA", "begin_at": "2026-04-02T10:30:00Z", "league": "European Pro League", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 128629, "score": 0}, {"team_id": 136900, "score": 0}], "team1": "megoshort", "team2": "Ursa"}, {"name": "Quarterfinal 2: MOUZ vs 1WIN", "begin_at": "2026-04-02T11:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134559, "score": 0}, {"team_id": 134536, "score": 0}], "team1": "MOUZ", "team2": "1win"}, {"name": "Quarterfinal 4: YB vs NGNB", "begin_at": "2026-04-02T11:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135697, "score": 0}, {"team_id": 135067, "score": 0}], "team1": "Yakult Brothers", "team2": "NGNB"}, {"name": "Upper bracket final: BST vs TBD", "begin_at": "2026-04-02T11:00:00Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 132800, "score": 0}], "team1": "BESTIA", "team2": "TBD"}, {"name": "FURY vs TGG", "begin_at": "2026-04-02T11:00:00Z", "league": "OCS", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 136938, "score": 0}, {"team_id": 136940, "score": 0}], "team1": "FURY", "team2": "The Gatos Guapos"}, {"name": "Round 3: TBD vs TBD", "begin_at": "2026-04-02T11:00:00Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 2: TBD vs TBD", "begin_at": "2026-04-02T11:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "BLG vs TYLOO", "begin_at": "2026-04-02T11:00:00Z", "league": "VCT", "tournament": "Group Alpha", "status": "not_started", "results": [{"team_id": 133379, "score": 0}, {"team_id": 133288, "score": 0}], "team1": "Bilibili Gaming", "team2": "TYLOO"}, {"name": "Quarterfinal 2: QWE vs TBD", "begin_at": "2026-04-02T11:00:00Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137488, "score": 0}], "team1": "QWENTRY", "team2": "TBD"}, {"name": "Semifinal 2: JS vs TBD", "begin_at": "2026-04-02T11:00:00Z", "league": "NODWIN Clutch Series", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134188, "score": 0}], "team1": "Johnny Speeds", "team2": "TBD"}, {"name": "Decider match: TBD vs TBD", "begin_at": "2026-04-02T12:00:00Z", "league": "CIS LAN Championship", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower Bracket Round 1 Match 2: TBD vs TBD", "begin_at": "2026-04-02T12:30:00Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "TS vs MMY", "begin_at": "2026-04-02T12:30:00Z", "league": "OCS", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 138402, "score": 0}, {"team_id": 138379, "score": 0}], "team1": "Team Secret", "team2": "MMY"}, {"name": "TS vs SN", "begin_at": "2026-04-02T12:30:00Z", "league": "Arena of Glory", "tournament": "Group Stage 1", "status": "not_started", "results": [{"team_id": 135683, "score": 0}, {"team_id": 136573, "score": 0}], "team1": "Team Secret", "team2": "Super Nova"}, {"name": "Upper bracket round 1 match 7: NSN vs NEXVOID", "begin_at": "2026-04-02T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 129461, "score": 0}, {"team_id": 138151, "score": 0}], "team1": "NSN", "team2": "NEXVOID"}, {"name": "Upper bracket round 1 match 6: LB vs QUBE", "begin_at": "2026-04-02T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137353, "score": 0}, {"team_id": 134069, "score": 0}], "team1": "Last Bullet", "team2": "The QUBE Esports"}, {"name": "Upper bracket round 1 match 5: ARISE vs LEGION", "begin_at": "2026-04-02T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137524, "score": 0}, {"team_id": 137344, "score": 0}], "team1": "Team Arise", "team2": "Legion"}, {"name": "Upper bracket round 1 match 4: CW vs 5S", "begin_at": "2026-04-02T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134264, "score": 0}, {"team_id": 138284, "score": 0}], "team1": "Chinggis Warriors", "team2": "5star"}, {"name": "Upper bracket round 1 match 3: ERUPT vs CTG", "begin_at": "2026-04-02T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 132488, "score": 0}, {"team_id": 135164, "score": 0}], "team1": "Eruption", "team2": "Change The Game"}, {"name": "Upper bracket round 1 match 2: FDG vs JS", "begin_at": "2026-04-02T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136024, "score": 0}, {"team_id": 136330, "score": 0}], "team1": "FengDa Gaming", "team2": "Just Swing"}, {"name": "Upper bracket round 1 match 1: BP vs BMZ", "begin_at": "2026-04-02T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135162, "score": 0}, {"team_id": 138152, "score": 0}], "team1": "Boring Players", "team2": "BMZ"}, {"name": "SHIN vs BHE", "begin_at": "2026-04-02T13:00:00Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group C", "status": "not_started", "results": [{"team_id": 135468, "score": 0}, {"team_id": 133326, "score": 0}], "team1": "ShindeN", "team2": "Bounty Hunters Esports"}, {"name": "IMP vs CRASH", "begin_at": "2026-04-02T13:00:00Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group C", "status": "not_started", "results": [{"team_id": 126377, "score": 0}, {"team_id": 137141, "score": 0}], "team1": "Imperial", "team2": "Crashers"}, {"name": "WLG vs SPAR", "begin_at": "2026-04-02T13:00:00Z", "league": "HLL", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 126215, "score": 0}, {"team_id": 138403, "score": 0}], "team1": "WLGaming Esports", "team2": "Spartans EU"}, {"name": "Lower bracket final: TBD vs TBD", "begin_at": "2026-04-02T13:00:00Z", "league": "DraculaN", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Quarterfinal 3: PARI vs TBD", "begin_at": "2026-04-02T14:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 135712, "score": 0}], "team1": "PARIVISION", "team2": "TBD"}, {"name": "Lower bracket final: TBD vs TBD", "begin_at": "2026-04-02T14:00:00Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "QUA vs RK", "begin_at": "2026-04-02T14:00:00Z", "league": "OCS", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 138381, "score": 0}, {"team_id": 138380, "score": 0}], "team1": "Quasar Esports", "team2": "Rankers"}, {"name": "Round 3: TBD vs TBD", "begin_at": "2026-04-02T14:00:00Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 1: TBD vs TBD", "begin_at": "2026-04-02T14:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket final: TBD vs TBD", "begin_at": "2026-04-02T14:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Winners match: AAB vs BB", "begin_at": "2026-04-02T14:00:00Z", "league": "European Pro League", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 128394, "score": 0}, {"team_id": 138288, "score": 0}], "team1": "AaB Esport", "team2": "Basement Bobs"}, {"name": "Quarterfinal 3: ECS vs URSA", "begin_at": "2026-04-02T14:00:00Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 129856, "score": 0}, {"team_id": 136900, "score": 0}], "team1": "ECSTATIC", "team2": "Ursa"}, {"name": "Grand final: TBD vs TBD", "begin_at": "2026-04-02T14:00:00Z", "league": "NODWIN Clutch Series", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "TDK vs EP", "begin_at": "2026-04-02T15:00:00Z", "league": "CIS LAN Championship", "tournament": "Group D", "status": "not_started", "results": [{"team_id": 137948, "score": 0}, {"team_id": 135978, "score": 0}], "team1": "TDK", "team2": "eternal premium"}, {"name": "SPARTA vs CYBERSHOKE Prospects", "begin_at": "2026-04-02T15:00:00Z", "league": "CIS LAN Championship", "tournament": "Group D", "status": "not_started", "results": [{"team_id": 136659, "score": 0}, {"team_id": 137500, "score": 0}], "team1": "SPARTA", "team2": "CYBERSHOKE Prospects"}, {"name": "G2N vs ES", "begin_at": "2026-04-02T15:00:00Z", "league": "Prime League 1st Division", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 137945, "score": 0}, {"team_id": 130010, "score": 0}], "team1": "G2 NORD", "team2": "Eintracht Spandau"}, {"name": "GOAL vs TPX", "begin_at": "2026-04-02T15:00:00Z", "league": "HLL", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 136763, "score": 0}, {"team_id": 134916, "score": 0}], "team1": "GOAL", "team2": "The ParadOx"}, {"name": "Upper Bracket Semifinals 1: G2 vs TBD", "begin_at": "2026-04-02T15:00:00Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 3210, "score": 0}], "team1": "G2", "team2": "TBD"}, {"name": "VIT vs GX", "begin_at": "2026-04-02T15:00:00Z", "league": "VCT", "tournament": "Group Omega", "status": "not_started", "results": [{"team_id": 128796, "score": 0}, {"team_id": 134423, "score": 0}], "team1": "Team Vitality", "team2": "GIANTX"}, {"name": "AE vs GMB", "begin_at": "2026-04-02T16:00:00Z", "league": "LIT", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 138435, "score": 0}, {"team_id": 136252, "score": 0}], "team1": "Aeterna Esports", "team2": "GMBLERS ESPORTS"}, {"name": "Elimination match: TBD vs TBD", "begin_at": "2026-04-02T16:00:00Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group C", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Winners match: TBD vs TBD", "begin_at": "2026-04-02T16:00:00Z", "league": "Betboom Circuit X Mayhem", "tournament": "Group C", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "TOG vs BIG", "begin_at": "2026-04-02T16:00:00Z", "league": "Prime League 1st Division", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 133759, "score": 0}, {"team_id": 125905, "score": 0}], "team1": "TeamOrangeGaming", "team2": "BIG"}, {"name": "HMBLE vs CG", "begin_at": "2026-04-02T17:00:00Z", "league": "LIT", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 137820, "score": 0}, {"team_id": 136722, "score": 0}], "team1": "HMBLE", "team2": "Colossal Gaming"}, {"name": "Quarterfinal 4: Na`Vi vs L1GA", "begin_at": "2026-04-02T17:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 1699, "score": 0}, {"team_id": 134134, "score": 0}], "team1": "Natus Vincere", "team2": "L1ga Team"}, {"name": "Lower bracket round 3 match 8: TBD vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket round 3 match 7: TBD vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket round 3 match 6: TBD vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket round 3 match 5: Lavked vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138370, "score": 0}], "team1": "Lavked", "team2": "TBD"}, {"name": "Lower bracket round 3 match 4: TBD vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket round 3 match 3: TBD vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket round 3 match 2: ex-Zero Tenacity vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137703, "score": 0}], "team1": "ex-Zero Tenacity", "team2": "TBD"}, {"name": "Lower bracket round 3 match 1: TBD vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Grand final: TBD vs TBD", "begin_at": "2026-04-02T17:00:00Z", "league": "Parken Challenger Championship", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}]}, "tomorrow": {"name": "завтра", "date": "03 April 2026", "matches": [{"name": "SSG vs WCG", "begin_at": "2026-04-03T00:00:00Z", "league": "North America League", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 126932, "score": 0}, {"team_id": 126938, "score": 0}], "team1": "Spacestation Gaming", "team2": "Wildcard Gaming"}, {"name": "Semifinals match 1: RNX vs XctN", "begin_at": "2026-04-03T01:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137156, "score": 0}, {"team_id": 1660, "score": 0}], "team1": "REKONIX", "team2": "Execration"}, {"name": "Upper bracket round 1 match 8: S2K vs BOSS", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136233, "score": 0}, {"team_id": 133907, "score": 0}], "team1": "Straight2Killin", "team2": "BOSS"}, {"name": "Upper bracket round 1 match 7: REGAIN vs FLY.R", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 133997, "score": 0}, {"team_id": 133304, "score": 0}], "team1": "regain", "team2": "FlyQuest RED"}, {"name": "Upper bracket round 1 match 6: Reign Above vs IP", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137350, "score": 0}, {"team_id": 138440, "score": 0}], "team1": "Reign Above", "team2": "insane players"}, {"name": "Upper bracket round 1 match 5: ZOMB vs Pulse", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 132891, "score": 0}, {"team_id": 137643, "score": 0}], "team1": "Zomblers", "team2": "Pulse"}, {"name": "Upper bracket round 1 match 4: F5 vs FV", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134773, "score": 0}, {"team_id": 138044, "score": 0}], "team1": "F5 Esports", "team2": "FarmVille"}, {"name": "Upper bracket round 1 match 3: O49 vs OverKnight", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137148, "score": 0}, {"team_id": 128002, "score": 0}], "team1": "Outfit 49", "team2": "OverKnight"}, {"name": "Upper bracket round 1 match 2: SE vs InC", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 137576, "score": 0}, {"team_id": 130401, "score": 0}], "team1": "Sakura Esports", "team2": "InControl"}, {"name": "Upper bracket round 1 match 1: LAG vs Club 333", "begin_at": "2026-04-03T01:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 132366, "score": 0}, {"team_id": 138415, "score": 0}], "team1": "LAG Gaming", "team2": "Club 333"}, {"name": "Upper bracket final: AEB vs MYV.GC", "begin_at": "2026-04-03T01:00:00Z", "league": "VCT", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 133475, "score": 0}, {"team_id": 136616, "score": 0}], "team1": "Akave Esports Black", "team2": "MYVRA GC"}, {"name": "Round 2: IP vs CHICANERY", "begin_at": "2026-04-03T01:30:00Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 138440, "score": 0}, {"team_id": 138378, "score": 0}], "team1": "insane players", "team2": "CHICANERY"}, {"name": "Round 2: REGAIN vs TA", "begin_at": "2026-04-03T01:30:00Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 133997, "score": 0}, {"team_id": 135230, "score": 0}], "team1": "regain", "team2": "Team Aether"}, {"name": "Round 2: InC vs GK", "begin_at": "2026-04-03T01:30:00Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 130401, "score": 0}, {"team_id": 138422, "score": 0}], "team1": "InControl", "team2": "girl kissers"}, {"name": "Round 2: O49 vs Reign Above", "begin_at": "2026-04-03T01:30:00Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 137148, "score": 0}, {"team_id": 137350, "score": 0}], "team1": "Outfit 49", "team2": "Reign Above"}, {"name": "Round 2: BOSS vs mouse", "begin_at": "2026-04-03T01:30:00Z", "league": "Dust2.us", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 133907, "score": 0}, {"team_id": 137275, "score": 0}], "team1": "BOSS", "team2": "mouse"}, {"name": "Lower bracket semifinal: TBD vs TBD", "begin_at": "2026-04-03T02:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket final: FV vs LAG", "begin_at": "2026-04-03T02:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138044, "score": 0}, {"team_id": 132366, "score": 0}], "team1": "FarmVille", "team2": "LAG Gaming"}, {"name": "Semifinals match 2: Nem vs TBD", "begin_at": "2026-04-03T04:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136650, "score": 0}], "team1": "Team Nemesis", "team2": "TBD"}, {"name": "Upper bracket semifinal 1: KNT vs SZ", "begin_at": "2026-04-03T04:00:00Z", "league": "Asia-Pacific League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 134675, "score": 0}, {"team_id": 127218, "score": 0}], "team1": "KINOTROPE gaming", "team2": "SCARZ"}, {"name": "Upper bracket quarterfinal 4: CYBME vs DK", "begin_at": "2026-04-03T04:00:00Z", "league": "Asia-Pacific League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138256, "score": 0}, {"team_id": 132922, "score": 0}], "team1": "Can You Be My Enemy", "team2": "Dplus"}, {"name": "Semifinal 1: Roar vs Xtreme", "begin_at": "2026-04-03T05:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136932, "score": 0}, {"team_id": 128329, "score": 0}], "team1": "Roar Gaming", "team2": "Xtreme Gaming"}, {"name": "DNS.C vs DK.C", "begin_at": "2026-04-03T05:00:00Z", "league": "LCK Challengers League", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 137831, "score": 0}, {"team_id": 132567, "score": 0}], "team1": "DN SOOPers Challengers", "team2": "Dplus KIA Challengers"}, {"name": "HLE vs T1.A", "begin_at": "2026-04-03T05:00:00Z", "league": "LCK Challengers League", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 128347, "score": 0}, {"team_id": 131040, "score": 0}], "team1": "Hanwha Life Esports Challengers", "team2": "T1 Academy"}, {"name": "Upper bracket semifinal 1: TBD vs TBD", "begin_at": "2026-04-03T06:00:00Z", "league": "Yuqilin", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "33 vs VS", "begin_at": "2026-04-03T06:00:00Z", "league": "CIS LAN Championship", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 137708, "score": 0}, {"team_id": 138426, "score": 0}], "team1": "BET-M 33", "team2": "Void Sentinels"}, {"name": "NEMI vs 5Actors", "begin_at": "2026-04-03T06:00:00Z", "league": "CIS LAN Championship", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 124522, "score": 0}, {"team_id": 138162, "score": 0}], "team1": "Nemiga", "team2": "5Actors"}, {"name": "Upper bracket quarterfinal 4: TBD vs TBD", "begin_at": "2026-04-03T06:00:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket quarterfinal 3: TBD vs TBD", "begin_at": "2026-04-03T06:00:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket quarterfinal 2: TBD vs TBD", "begin_at": "2026-04-03T06:00:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket quarterfinal 1: TBD vs TBD", "begin_at": "2026-04-03T06:00:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "SP vs GAM", "begin_at": "2026-04-03T06:00:00Z", "league": "Arena of Glory", "tournament": "Group Stage 1", "status": "not_started", "results": [{"team_id": 133967, "score": 0}, {"team_id": 138069, "score": 0}], "team1": "Saigon Phantom", "team2": "GAM Esports"}, {"name": "Upper bracket quarterfinal 4: TBD vs TBD", "begin_at": "2026-04-03T06:10:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket quarterfinal 3: TBD vs TBD", "begin_at": "2026-04-03T06:10:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket quarterfinal 2: TBD vs TBD", "begin_at": "2026-04-03T06:10:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket quarterfinal 1: TBD vs TBD", "begin_at": "2026-04-03T06:10:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 2: TBD vs TBD", "begin_at": "2026-04-03T06:45:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 1: TBD vs TBD", "begin_at": "2026-04-03T06:45:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket semifinal 2: TBD vs TBD", "begin_at": "2026-04-03T06:45:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket semifinal 1: TBD vs TBD", "begin_at": "2026-04-03T06:45:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 2: TBD vs TBD", "begin_at": "2026-04-03T06:55:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket quarterfinal 1: TBD vs TBD", "begin_at": "2026-04-03T06:55:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket semifinal 2: TBD vs TBD", "begin_at": "2026-04-03T06:55:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket semifinal 1: TBD vs TBD", "begin_at": "2026-04-03T06:55:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "DRAMA vs BEE", "begin_at": "2026-04-03T07:00:00Z", "league": "HLC Belgrade Pro", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 138146, "score": 0}, {"team_id": 128412, "score": 0}], "team1": "Drama eSports", "team2": "BEE"}, {"name": "Grand final: TBD vs TBD", "begin_at": "2026-04-03T07:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket round 1 match 2: ex-PSG vs FX", "begin_at": "2026-04-03T07:00:00Z", "league": "Asia-Pacific League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138390, "score": 0}, {"team_id": 129774, "score": 0}], "team1": "Ex-PSG Talon", "team2": "FearX"}, {"name": " LIT Team vs ANK Gaming", "begin_at": "2026-04-03T07:00:00Z", "league": "Garena Challenger Series", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 138161, "score": 0}, {"team_id": 135988, "score": 0}], "team1": " LIT Team", "team2": "ANK Gaming"}, {"name": "Semifinal 2: VG vs TBD", "begin_at": "2026-04-03T07:30:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 1676, "score": 0}], "team1": "Vici Gaming", "team2": "TBD"}, {"name": "Lower bracket semifinal 2: TBD vs TBD", "begin_at": "2026-04-03T07:30:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket semifinal 1: TBD vs TBD", "begin_at": "2026-04-03T07:30:00Z", "league": "RLCS OC", "tournament": "Group A", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket semifinal 2: TBD vs TBD", "begin_at": "2026-04-03T07:40:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket semifinal 1: TBD vs TBD", "begin_at": "2026-04-03T07:40:00Z", "league": "RLCS OC", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Semifinal 1: TBD vs TBD", "begin_at": "2026-04-03T08:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "GEN vs KT", "begin_at": "2026-04-03T08:00:00Z", "league": "LCK", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 2882, "score": 0}, {"team_id": 63, "score": 0}], "team1": "Gen.G", "team2": "KT Rolster"}, {"name": "Round 3: RE vs OMG", "begin_at": "2026-04-03T08:00:00Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 132927, "score": 0}, {"team_id": 137584, "score": 0}], "team1": "Rune Eaters", "team2": "Omega"}, {"name": "CB vs ZAN", "begin_at": "2026-04-03T08:00:00Z", "league": "OCS", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 137303, "score": 0}, {"team_id": 138097, "score": 0}], "team1": "Cheeseburger", "team2": "ZAN Esports"}, {"name": "Gen.G vs GE", "begin_at": "2026-04-03T08:00:00Z", "league": "VCT", "tournament": "Group Alpha", "status": "not_started", "results": [{"team_id": 128473, "score": 0}, {"team_id": 129660, "score": 0}], "team1": "Gen.G Esports", "team2": "Global Esports"}, {"name": "Elimination match: OBSB vs zajezdzacze", "begin_at": "2026-04-03T08:00:00Z", "league": "European Pro League", "tournament": "Group C", "status": "not_started", "results": [{"team_id": 137449, "score": 0}, {"team_id": 138089, "score": 0}], "team1": "OlyBet SB", "team2": "zajezdzacze"}, {"name": "ONIC vs GEEK", "begin_at": "2026-04-03T08:15:00Z", "league": "MPL Indonesia", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 134974, "score": 0}, {"team_id": 135294, "score": 0}], "team1": "ONIC", "team2": "Geek Fam ID"}, {"name": "Upper bracket semifinal 2: TBD vs TBD", "begin_at": "2026-04-03T08:30:00Z", "league": "Yuqilin", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Elimination match: TBD vs TBD", "begin_at": "2026-04-03T09:00:00Z", "league": "CIS LAN Championship", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Winners match: TBD vs TBD", "begin_at": "2026-04-03T09:00:00Z", "league": "CIS LAN Championship", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Upper bracket quarterfinal 4: Ding Cuts vs GZ", "begin_at": "2026-04-03T09:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138015, "score": 0}, {"team_id": 125873, "score": 0}], "team1": "Ding Cuts", "team2": "Ground Zero"}, {"name": "Upper bracket quarterfinal 3: RSTR vs Skele", "begin_at": "2026-04-03T09:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 127114, "score": 0}, {"team_id": 138090, "score": 0}], "team1": "Rooster", "team2": "Skele"}, {"name": "Upper bracket quarterfinal 2: Arcade Esports vs Abyssal", "begin_at": "2026-04-03T09:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 133333, "score": 0}, {"team_id": 138092, "score": 0}], "team1": "Arcade Esports", "team2": "Abyssal"}, {"name": "Upper bracket quarterfinal 1: MF vs Time Waves", "begin_at": "2026-04-03T09:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 131110, "score": 0}, {"team_id": 137596, "score": 0}], "team1": "Mindfreak", "team2": "Time Waves"}, {"name": "SRG vs VAM", "begin_at": "2026-04-03T09:00:00Z", "league": "MPL Malaysia", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 135141, "score": 0}, {"team_id": 135489, "score": 0}], "team1": "Selangor Red Giants", "team2": "Team Vamos"}, {"name": "DRG vs NOVA", "begin_at": "2026-04-03T09:00:00Z", "league": "VCT", "tournament": "Group Omega", "status": "not_started", "results": [{"team_id": 133279, "score": 0}, {"team_id": 133287, "score": 0}], "team1": "Dragon Ranger Gaming", "team2": "Nova Esports"}, {"name": "FPL vs TF", "begin_at": "2026-04-03T09:00:00Z", "league": "Arena of Glory", "tournament": "Group Stage 1", "status": "not_started", "results": [{"team_id": 136576, "score": 0}, {"team_id": 133850, "score": 0}], "team1": "FPT Polytechnic", "team2": "Team Flash"}, {"name": "FaZe vs BEE", "begin_at": "2026-04-03T09:30:00Z", "league": "HLC Belgrade Pro", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 3212, "score": 0}, {"team_id": 128412, "score": 0}], "team1": "FaZe", "team2": "BEE"}, {"name": "TRI vs HAVEN", "begin_at": "2026-04-03T09:30:00Z", "league": "Urban Riga", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 125071, "score": 0}, {"team_id": 134057, "score": 0}], "team1": "Tricked", "team2": "HAVENs"}, {"name": "BST vs BIG.A", "begin_at": "2026-04-03T09:30:00Z", "league": "Urban Riga", "tournament": "Group B", "status": "not_started", "results": [{"team_id": 132800, "score": 0}, {"team_id": 126694, "score": 0}], "team1": "BESTIA", "team2": "BIG Academy"}, {"name": "PF vs ZETA", "begin_at": "2026-04-03T09:30:00Z", "league": "OCS", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 133199, "score": 0}, {"team_id": 135271, "score": 0}], "team1": "Poker Face", "team2": "ZETA DIVISION"}, {"name": "Lower bracket round 1 match 1: LFONN vs TBD", "begin_at": "2026-04-03T10:00:00Z", "league": "Asia-Pacific League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 138391, "score": 0}], "team1": "LFO No Name", "team2": "TBD"}, {"name": "BFX vs BRO", "begin_at": "2026-04-03T10:00:00Z", "league": "LCK", "tournament": "Rounds 1-2", "status": "not_started", "results": [{"team_id": 134115, "score": 0}, {"team_id": 128218, "score": 0}], "team1": "BNK FEARX", "team2": "HANJIN BRION"}, {"name": "Lower Bracket Semifinal 1: TBD vs TBD", "begin_at": "2026-04-03T10:00:00Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket final: TBD vs TBD", "begin_at": "2026-04-03T10:00:00Z", "league": "PGL", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "T1 vs VARREL", "begin_at": "2026-04-03T10:00:00Z", "league": "VCT", "tournament": "Group Omega", "status": "not_started", "results": [{"team_id": 128647, "score": 0}, {"team_id": 134426, "score": 0}], "team1": "T1", "team2": "VARREL"}, {"name": "Lower bracket quarterfinal 1: trigger vs Cure", "begin_at": "2026-04-03T10:00:00Z", "league": "RSL Revival", "tournament": "Playoffs", "status": "not_started", "results": [{"player_id": 43024, "score": 0}, {"player_id": 43090, "score": 0}], "team1": "trigger", "team2": "Cure"}, {"name": "Semifinal 1: ALGO vs TBD", "begin_at": "2026-04-03T10:00:00Z", "league": "CCT Europe", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 136539, "score": 0}], "team1": "ALGO Esports", "team2": "TBD"}, {"name": "DCG vs HKA", "begin_at": "2026-04-03T10:00:00Z", "league": "Garena Challenger Series", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 133856, "score": 0}, {"team_id": 133966, "score": 0}], "team1": "Deep Cross Gaming", "team2": "Hong Kong Attitude"}, {"name": "Upper bracket final: AG.SP vs WOL", "begin_at": "2026-04-03T10:30:00Z", "league": "King Pro League", "tournament": "Playoffs", "status": "not_started", "results": [{"team_id": 129030, "score": 0}, {"team_id": 129564, "score": 0}], "team1": "AG Super Play", "team2": "Wolves"}, {"name": "Winners match: STA vs ex-Zero Tenacity", "begin_at": "2026-04-03T10:30:00Z", "league": "European Pro League", "tournament": "Group C", "status": "not_started", "results": [{"team_id": 137861, "score": 0}, {"team_id": 137703, "score": 0}], "team1": "STATE", "team2": "ex-Zero Tenacity"}, {"name": "Semifinal 2: TBD vs TBD", "begin_at": "2026-04-03T11:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Grand final: TBD vs TBD", "begin_at": "2026-04-03T11:00:00Z", "league": "BLAST Slam", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket semifinal: TBD vs TBD", "begin_at": "2026-04-03T11:00:00Z", "league": "Yuqilin", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Round 3: ex-RUBY vs TNC", "begin_at": "2026-04-03T11:00:00Z", "league": "CCT Europe", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 137932, "score": 0}, {"team_id": 137416, "score": 0}], "team1": "ex-RUBY", "team2": "TNC"}, {"name": "CR vs OSG", "begin_at": "2026-04-03T11:00:00Z", "league": "OCS", "tournament": "Group Stage", "status": "not_started", "results": [{"team_id": 134817, "score": 0}, {"team_id": 136915, "score": 0}], "team1": "Crazy Raccoon", "team2": "ONSIDE Gaming"}, {"name": "FPX vs AG", "begin_at": "2026-04-03T11:00:00Z", "league": "VCT", "tournament": "Group Alpha", "status": "not_started", "results": [{"team_id": 128540, "score": 0}, {"team_id": 128974, "score": 0}], "team1": "FunPlus Phoenix", "team2": "All Gamers"}, {"name": "DEWA vs NAVI", "begin_at": "2026-04-03T11:15:00Z", "league": "MPL Indonesia", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 135293, "score": 0}, {"team_id": 136562, "score": 0}], "team1": "Dewa United Esports", "team2": "Natus Vincere"}, {"name": "Lower bracket quarterfinal 2: ByuN vs Rogue", "begin_at": "2026-04-03T11:30:00Z", "league": "RSL Revival", "tournament": "Playoffs", "status": "not_started", "results": [{"player_id": 43055, "score": 0}, {"player_id": 43094, "score": 0}], "team1": "ByuN", "team2": "Rogue"}, {"name": "FaZe vs DRAMA", "begin_at": "2026-04-03T12:00:00Z", "league": "HLC Belgrade Pro", "tournament": "Group A", "status": "not_started", "results": [{"team_id": 3212, "score": 0}, {"team_id": 138146, "score": 0}], "team1": "FaZe", "team2": "Drama eSports"}, {"name": "Decider match: TBD vs TBD", "begin_at": "2026-04-03T12:00:00Z", "league": "CIS LAN Championship", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "RRQ.T vs REY", "begin_at": "2026-04-03T12:15:00Z", "league": "MPL Malaysia", "tournament": "Regular Season", "status": "not_started", "results": [{"team_id": 138306, "score": 0}, {"team_id": 135488, "score": 0}], "team1": "RRQ Tora", "team2": "Team Rey"}, {"name": "Lower Bracket Semifinal 2: TBD vs TBD", "begin_at": "2026-04-03T12:30:00Z", "league": "Stake Ranked", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "OSE vs TS", "begin_at": "2026-04-03T12:30:00Z", "league": "Arena of Glory", "tournament": "Group Stage 1", "status": "not_started", "results": [{"team_id": 135985, "score": 0}, {"team_id": 135683, "score": 0}], "team1": "One Star Esports", "team2": "Team Secret"}, {"name": "Elimination match: TBD vs TBD", "begin_at": "2026-04-03T13:00:00Z", "league": "Urban Riga", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Winners match: TBD vs TBD", "begin_at": "2026-04-03T13:00:00Z", "league": "Urban Riga", "tournament": "Group B", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}, {"name": "Lower bracket round 1 match 3: TBD vs TBD", "begin_at": "2026-04-03T13:00:00Z", "league": "ESL Challenger League", "tournament": "Playoffs", "status": "not_started", "results": [], "team1": "TBD", "team2": "TBD"}]}};
        let currentPeriod = 'today';

        // Новая функция для запросов через PHP прокси
        async function fetchFromAPI(path) {
            try {
                const response = await fetch(`?action=api&path=${path}`);
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                return null;
            }
        }

        // Функция получения реальных матчей через прокси
        async function fetchRealTimeMatches(period) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            let fromDate, toDate;
            if (period === 'yesterday') {
                fromDate = new Date(today);
                fromDate.setDate(fromDate.getDate() - 1);
                toDate = today;
            } else if (period === 'today') {
                fromDate = today;
                toDate = new Date(today);
                toDate.setDate(toDate.getDate() + 1);
            } else {
                fromDate = new Date(today);
                fromDate.setDate(fromDate.getDate() + 1);
                toDate = new Date(fromDate);
                toDate.setDate(toDate.getDate() + 1);
            }

            const path = `/matches?range[begin_at]=${fromDate.toISOString()},${toDate.toISOString()}&per_page=100&sort=begin_at`;
            const apiData = await fetchFromAPI(path);

            if (apiData && apiData.length > 0) {
                // Конвертируем API данные в ваш формат
                return apiData.map(match => ({
                    name: match.name || `${match.opponents?.[0]?.opponent?.name || 'TBD'} vs ${match.opponents?.[1]?.opponent?.name || 'TBD'}`,
                    begin_at: match.begin_at,
                    league: match.league?.name || "Неизвестная лига",
                    tournament: match.tournament?.name || "Неизвестный турнир",
                    status: match.status,
                    results: match.results || [],
                    team1: match.opponents?.[0]?.opponent?.name || "TBD",
                    team2: match.opponents?.[1]?.opponent?.name || "TBD"
                }));
            }
            return null;
        }

        // Функция отображения матчей (ОСТАЕТСЯ БЕЗ ИЗМЕНЕНИЙ)
        function renderMatches(period, matches = null) {
            const container = $('#matches-container');

            // Если переданы свежие данные - используем их
            let data;
            if (matches) {
                data = {
                    name: matchesData[period]?.name || period,
                    date: matchesData[period]?.date || '',
                    matches: matches
                };
            } else {
                data = matchesData[period];
            }

            if (!data || !data.matches || data.matches.length === 0) {
                container.html(`
                    <div class="empty-state" itemscope itemtype="https://schema.org/Thing">
                        <p>😔 На ${data?.name || period} матчей не найдено</p>
                        <p>Попробуйте посмотреть матчи на другой день</p>
                        <p>📅 <a href="#" onclick="setActivePeriod('yesterday'); return false;">Вчерашние матчи</a> |
                           <a href="#" onclick="setActivePeriod('tomorrow'); return false;">Матчи на завтра</a></p>
                    </div>
                `);
                return;
            }

            let html = '';
            let matchList = [];

            for (let i = 0; i < data.matches.length; i++) {
                const match = data.matches[i];
                matchList.push(match.name || `${match.team1} vs ${match.team2}`);

                let matchTime = '';
                let isoDate = '';
                if (match.begin_at) {
                    const date = new Date(match.begin_at);
                    isoDate = match.begin_at;
                    matchTime = date.toLocaleString('ru-RU', {
                        day: '2-digit',
                        month: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }

                let statusClass = 'status-not_started';
                let statusText = '⏰ Предстоящий';
                if (match.status === 'running') {
                    statusClass = 'status-running';
                    statusText = '🔴 Идет сейчас';
                } else if (match.status === 'finished') {
                    statusClass = 'status-finished';
                    statusText = '✅ Завершен';
                }

                let resultsHtml = '';
                let resultText = '';
                if (match.results && match.results.length > 0) {
                    resultText = match.results.map(r => `${r.team_id}: ${r.score}`).join(', ');
                    resultsHtml = `<div style="margin-top: 10px;"><strong>Результат:</strong> ${resultText}</div>`;
                }

                html += `
                    <div class="match-card" itemscope itemtype="https://schema.org/SportsEvent">
                        <div class="match-header">
                            <div class="tournament" itemprop="name">${escapeHtml(match.tournament)}</div>
                            <div class="league" itemprop="organizer" itemscope itemtype="https://schema.org/Organization">
                                <span itemprop="name">${escapeHtml(match.league)}</span>
                            </div>
                        </div>
                        <div class="match-content">
                            <div class="teams">
                                <div class="team" itemprop="homeTeam" itemscope itemtype="https://schema.org/SportsTeam">
                                    <div class="team-name" itemprop="name">${escapeHtml(match.team1)}</div>
                                </div>
                                <div class="vs">VS</div>
                                <div class="team" itemprop="awayTeam" itemscope itemtype="https://schema.org/SportsTeam">
                                    <div class="team-name" itemprop="name">${escapeHtml(match.team2)}</div>
                                </div>
                            </div>
                            <div class="match-info">
                                ${matchTime ? `<div>🕐 Начало: <time datetime="${isoDate}" itemprop="startDate">${matchTime}</time></div>` : ''}
                                <div class="status ${statusClass}" itemprop="eventStatus">${statusText}</div>
                                ${resultsHtml}
                                ${resultText ? `<meta itemprop="score" content="${resultText}">` : ''}
                            </div>
                        </div>
                    </div>
                `;
            }

            container.html(html);

            const jsonLd = {
                "@context": "https://schema.org",
                "@type": "ItemList",
                "name": `${data.name} киберспортивные матчи`,
                "description": `Список киберспортивных матчей на ${data.name}`,
                "numberOfItems": data.matches.length,
                "itemListElement": matchList.map((name, idx) => ({
                    "@type": "ListItem",
                    "position": idx + 1,
                    "name": name
                }))
            };

            $('<script>').attr('type', 'application/ld+json').text(JSON.stringify(jsonLd)).appendTo(container);
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Обновленная функция загрузки матчей (сначала пытается real-time, потом кэш)
        async function loadMatches(period, showLoading = true) {
            if (showLoading) {
                $('#matches-container').html('<div style="text-align: center; padding: 40px;"><div>Загрузка матчей...</div></div>');
            }

            // Пытаемся получить свежие данные через PHP прокси
            const freshMatches = await fetchRealTimeMatches(period);

            if (freshMatches && freshMatches.length > 0) {
                // Используем свежие данные
                renderMatches(period, freshMatches);
                console.log(`✅ Real-time данные загружены для ${period}`);
            } else {
                // Используем кэшированные данные
                renderMatches(period);
                console.log(`📦 Использованы кэшированные данные для ${period}`);
            }
        }

        function setActivePeriod(period) {
            currentPeriod = period;

            $('.nav-btn').removeClass('active');
            $(`.nav-btn[data-period="${period}"]`).addClass('active');

            const data = matchesData[period];
            if (data && data.date) {
                $('#current-date').text(data.date + ' • ' + data.name);
                document.title = `Киберспортивные матчи на ${data.name} - расписание и результаты`;
            }

            loadMatches(period);
        }

        // Автообновление каждые 30 секунд для сегодняшних матчей
        let autoRefreshInterval = null;

        function startAutoRefresh() {
            if (autoRefreshInterval) clearInterval(autoRefreshInterval);
            autoRefreshInterval = setInterval(() => {
                if (currentPeriod === 'today') {
                    console.log('🔄 Автообновление...');
                    loadMatches('today', false);
                }
            }, 30000);
        }

        $(document).ready(function() {
            const initialData = matchesData['today'];
            if (initialData && initialData.date) {
                $('#current-date').text(initialData.date + ' • ' + initialData.name);
            }

            loadMatches('today');
            startAutoRefresh();

            $('.nav-btn').on('click', function() {
                const period = $(this).data('period');
                if (period !== currentPeriod) {
                    setActivePeriod(period);
                }
            });
        });
    </script>
</body>
</html>