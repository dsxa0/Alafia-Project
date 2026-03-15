<?php
session_start();


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}


$products = [
    [
        'name'     => 'ميزان ضغط (Pressure Gauge)',
        'en_name'  => 'ALPK2 Sphygmomanometer',
        'price'    => '85,000 ج.س',
        'image'    => 'IMG-20260109-WA0016.jpg',
        'badge'    => 'متوفر',
        'features' => ['تصميم مريح للاستخدام الطويل', 'جودة تصنيع ممتازة', 'مناسبة لجميع التخصصات الطبية'],
    ],
    [
        'name'     => 'السماعات الطبية (Stethoscope)',
        'en_name'  => 'Professional Stethoscope NRM2019',
        'price'    => '45,000 ج.س',
        'image'    => 'IMG-20260109-WA0017.jpg',
        'badge'    => 'متوفر',
        'features' => ['تصميم مريح للاستخدام الطويل', 'جودة تصنيع ممتازة', 'مناسبة لجميع التخصصات الطبية'],
    ],
    [
        'name'     => 'جهاز كولوريميتر (Colorimeter)',
        'en_name'  => 'Labtech Photoelectric Colorimeter',
        'price'    => '320,000 ج.س',
        'image'    => 'IMG-20260109-WA0021.jpg',
        'badge'    => 'الأفضل في السودان',
        'features' => ['جهاز الكلورميتر الأفضل في السودان', 'بافضل سعر في السودان', 'نتائج دقيقة وسرعة في الفحص'],
    ],
    [
        'name'     => 'جهاز هيموجلوبين (Hemoglobin Test)',
        'en_name'  => 'EcoTest Hb Analyzer',
        'price'    => '130,000 ج.س',
        'image'    => 'IMG-20260109-WA0035.jpg',
        'badge'    => 'أفضل سعر',
        'features' => ['نتائج دقيقة وممتازة', 'جودة تصنيع متينة', 'أفضل سعر في السودان'],
    ],
    [
        'name'     => 'قفازات فحص لاتكس (Examination Gloves)',
        'en_name'  => 'CleanGuard Latex Gloves – 100 pcs',
        'price'    => '18,000 ج.س',
        'image'    => 'IMG-20260109-WA0039.jpg',
        'badge'    => 'عرض خاص',
        'features' => ['أفضل سعر في السودان', 'سعر خاص لصحاب المتجار', 'صناعة جيدة وأكسبير بعيد'],
    ],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alafia Medical Store – المنتجات</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --teal:    #1abc9c;
            --teal-dk: #148f77;
            --navy:    #1a2e4a;
            --white:   #ffffff;
            --gray-bg: #f0f6fb;
            --card-bg: #ffffff;
            --shadow:  0 4px 24px rgba(26,44,74,0.10);
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--gray-bg);
            color: var(--navy);
            min-height: 100vh;
            direction: rtl;
        }


        header {
            background: linear-gradient(135deg, var(--navy) 0%, #234567 100%);
            color: var(--white);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
            box-shadow: 0 4px 20px rgba(26,44,74,.25);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header-logo img {
            height: 46px;
            width: auto;
            filter: brightness(0) invert(1);   /* white logo on dark header */
        }
        .header-title {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: .5px;
        }
        .header-title span { color: var(--teal); }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .welcome-text {
            font-size: 13px;
            opacity: .8;
        }
        .btn-logout {
            background: rgba(255,255,255,.12);
            border: 1.5px solid rgba(255,255,255,.25);
            color: var(--white);
            font-family: 'Cairo', sans-serif;
            font-size: 13px;
            font-weight: 700;
            padding: 7px 18px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s;
        }
        .btn-logout:hover { background: rgba(255,255,255,.22); }


        .hero {
            background: linear-gradient(90deg, var(--teal) 0%, var(--teal-dk) 100%);
            color: var(--white);
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .hero h1 { font-size: 22px; font-weight: 900; }
        .hero p  { font-size: 13px; opacity: .88; margin-top: 4px; }
        .product-count {
            background: rgba(255,255,255,.2);
            border-radius: 30px;
            padding: 8px 22px;
            font-size: 14px;
            font-weight: 700;
        }


        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 36px 24px 60px;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 28px;
        }


        .product-card {
            background: var(--card-bg);
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
            animation: fadeUp .4s ease both;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(26,44,74,.18);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .product-card:nth-child(1) { animation-delay: .05s }
        .product-card:nth-child(2) { animation-delay: .10s }
        .product-card:nth-child(3) { animation-delay: .15s }
        .product-card:nth-child(4) { animation-delay: .20s }
        .product-card:nth-child(5) { animation-delay: .25s }

        .card-img-wrap {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: linear-gradient(135deg, #e8f8f5, #d0f0ea);
        }
        .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }
        .product-card:hover .card-img-wrap img {
            transform: scale(1.06);
        }

        .badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--teal);
            color: var(--white);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(26,188,156,.4);
        }

        .card-body {
            padding: 20px 20px 16px;
        }
        .card-body h3 {
            font-size: 15px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1.4;
            margin-bottom: 4px;
        }
        .card-body .en-name {
            font-size: 11px;
            color: #7f8c8d;
            margin-bottom: 14px;
        }


        .features {
            list-style: none;
            margin-bottom: 16px;
        }
        .features li {
            font-size: 12px;
            color: #445;
            padding: 3px 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .features li::before {
            content: '●';
            color: var(--teal);
            font-size: 8px;
            flex-shrink: 0;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 20px;
            border-top: 1px solid #eef3f8;
            background: #fafcfe;
        }
        .price {
            font-size: 17px;
            font-weight: 900;
            color: var(--teal-dk);
        }
        .btn-buy {
            background: linear-gradient(135deg, var(--navy), #234567);
            color: var(--white);
            font-family: 'Cairo', sans-serif;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background .2s, transform .15s;
        }
        .btn-buy:hover {
            background: linear-gradient(135deg, var(--teal-dk), var(--teal));
            transform: translateY(-1px);
        }


        .contact-bar {
            background: var(--navy);
            color: var(--white);
            text-align: center;
            padding: 18px 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 28px;
            flex-wrap: wrap;
        }
        .contact-bar a {
            color: var(--teal);
            text-decoration: none;
            font-weight: 700;
        }
        .contact-item { display: flex; align-items: center; gap: 6px; }


        @media (max-width: 560px) {
            header { padding: 0 16px; }
            .hero  { padding: 20px 16px; }
            .container { padding: 24px 14px 40px; }
            .header-title { font-size: 15px; }
        }
    </style>
</head>
<body>


<header>
    <div class="header-logo">
        <img src="logoo.jpg" alt="AMS Logo">
        <div class="header-title">
            <span>Alafia</span> Medical Store
        </div>
    </div>
    <div class="header-right">
        <span class="welcome-text">Hello <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="logout.php" class="btn-logout">تسجيل الخروج ←</a>
    </div>
</header>


<div class="hero">
    <div>
        <h1>🏥 قائمة المنتجات الطبية</h1>
        <p>الخرطوم – مدني &nbsp;|&nbsp; 0124059328</p>
    </div>

</div>


<div class="container">
    <div class="products-grid">

        <?php foreach ($products as $p): ?>
        <div class="product-card">

            <div class="card-img-wrap">
                <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                <span class="badge"><?= htmlspecialchars($p['badge']) ?></span>
            </div>

            <div class="card-body">
                <h3><?= htmlspecialchars($p['name']) ?></h3>
                <p class="en-name"><?= htmlspecialchars($p['en_name']) ?></p>
                <ul class="features">
                    <?php foreach ($p['features'] as $f): ?>
                        <li><?= htmlspecialchars($f) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="card-footer">
                <span class="price"><?= htmlspecialchars($p['price']) ?></span>
                <button class="btn-buy">🛒 اشتري الآن</button>
            </div>

        </div>
        <?php endforeach; ?>

    </div>
</div>


<div class="contact-bar">
    <span class="contact-item">📞 <a href="tel:0124059328">0124059328</a></span>
    <span class="contact-item">📍 الخرطوم – مدني</span>
    <span class="contact-item">© 2026 Alafia Medical Store</span>
</div>

</body>
</html>
