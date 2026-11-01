<?php
// SeyirKutusu Resmi Tanıtım & İndirme Portalı
$updateJsonUrl = 'https://raw.githubusercontent.com/JosephMCKennedy/sk-app-update/refs/heads/main/update.json';
$defaultVersion = '12.6';
$defaultApkUrl = 'https://josephmckennedy.github.io/sk-app-update/app-release.apk';
$changelog = [
    'Seyir-Ci Sosyal Ağı: Profilinizi herkese açık yapabilme, takip sistemi ve akış paylaşımları 👥',
    'Film, Dizi & Anime Paylaşımı: İçerikleri kart olarak gönderiye ekleme ve topluluğa önerme 🎬',
    'Kesintisiz Koleksiyon Sistemi: Koleksiyondaki tüm yapımları baştan sona sırayla izleme 🎞️',
    'Sinema Dünyası & Haberler: Vizyon gelişmeleri ve son haberleri ana sayfada anlık görme 📰',
    'Telefondan Android TV\'ye tek tıkla senkron içerik aktarımı (Kumanda çilesine son) 📺',
    'Alternatif yayınlar için anlık Çoklu Kaynak Hız Yarışı motoru ⚡'
];

try {
    $context = stream_context_create(['http' => ['timeout' => 2]]);
    $raw = @file_get_contents($updateJsonUrl, false, $context);
    if ($raw) {
        $json = json_decode($raw, true);
        if (!empty($json['versionName'])) $defaultVersion = $json['versionName'];
        if (!empty($json['apkUrl'])) $defaultApkUrl = $json['apkUrl'];
        if (!empty($json['changelog']) && is_array($json['changelog'])) $changelog = $json['changelog'];
    }
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeyirKutusu - Film & Dizi İzle, Kısa Reels Dizileri, Kore Dramaları | Android & TV APK</title>
    
    <!-- Meta Açıklamaları & SEO -->
    <meta name="description" content="SeyirKutusu ile vizyon filmleri, yabancı diziler, dikey reels kısa diziler ve popüler Kore dramalarını (K-Drama) 1080p Full HD izleyin. Tek tıkla Android TV'ye aktarım, çoklu kaynak hız yarışı ve çevrimdışı indirme desteği.">
    <meta name="keywords" content="film izle, dizi izle, seyirkutusu, kısa dizi izle, drama reels izle, dikey dizi, kore drama izle, kore dizileri izle, diyarların efendisi izle, ejderhaya yakalandım izle, queen of tears izle, seyirkutusu apk indir, android tv film uygulaması">
    <meta name="theme-color" content="#08080a">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://seyirkutusu.space/">
    
    <!-- OpenGraph Sosyal Medya Önizlemeleri -->
    <meta property="og:title" content="SeyirKutusu - Film & Dizi, Kısa Diziler ve K-Drama Merkezi">
    <meta property="og:description" content="Android TV ve mobil cihazlarda kesintisiz sinema, popüler yabancı diziler, dikey reels diziler ve Kore dramaları. Hemen ücretsiz APK indirin.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://seyirkutusu.space/">
    <meta property="og:image" content="https://josephmckennedy.github.io/sk-app-update/banner.png">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SeyirKutusu - Android TV & Mobil Sinema Uygulaması">
    <meta name="twitter:description" content="Filmler, diziler, reels kısa diziler ve Kore dramaları tek ekranda. Reklamsız, donmasız ve ücretsiz.">
    <meta name="twitter:image" content="https://josephmckennedy.github.io/sk-app-update/banner.png">

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "SoftwareApplication",
          "name": "SeyirKutusu",
          "operatingSystem": "Android 5.0+, Android TV, Google TV, Fire TV",
          "applicationCategory": "EntertainmentApplication",
          "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "TRY"
          },
          "description": "Android TV ve mobil cihazlar için film, yabancı dizi, dikey reels kısa dizileri ve Kore dramalarını tek ekranda sunan ücretsiz medya platformu.",
          "downloadUrl": "https://josephmckennedy.github.io/sk-app-update/app-release.apk"
        },
        {
          "@type": "WebSite",
          "name": "SeyirKutusu",
          "url": "https://seyirkutusu.space/",
          "potentialAction": {
            "@type": "SearchAction",
            "target": "https://seyirkutusu.space/film-dizi-izle.html?q={search_term_string}",
            "query-input": "required name=search_term_string"
          }
        }
      ]
    }
    </script>

    <style>

        :root {
            --bg-dark: #08080a;
            --bg-surface: #101014;
            --bg-card: rgba(20, 20, 26, 0.78);
            --bg-card-hover: rgba(28, 28, 36, 0.95);
            --primary-orange: #ff6a00;
            --accent-orange: #ff8c00;
            --primary-gradient: linear-gradient(135deg, #ff6a00 0%, #ff8c00 100%);
            --glow-color: rgba(255, 106, 0, 0.45);
            --border-subtle: rgba(255, 255, 255, 0.08);
            --border-focus: rgba(255, 106, 0, 0.35);
            --text-primary: #ffffff;
            --text-secondary: #9da0a8;
            --text-muted: #65676e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-primary);
            overflow-x: hidden;
            line-height: 1.6;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(255, 106, 0, 0.08) 0%, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(255, 140, 0, 0.06) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255, 106, 0, 0.02) 0%, transparent 70%);
            background-attachment: fixed;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 8%;
            background: rgba(8, 8, 10, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-subtle);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            box-shadow: 0 0 20px var(--glow-color);
        }

        .logo-text {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: var(--text-primary);
        }

        .logo-text span {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        nav a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14.5px;
            font-weight: 500;
            transition: color 0.2s ease;
            position: relative;
        }

        nav a:hover, nav a.active {
            color: #fff;
        }

        nav a.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--primary-orange);
            border-radius: 2px;
            box-shadow: 0 0 8px var(--primary-orange);
        }

        .nav-badge {
            background: var(--primary-gradient);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 20px;
            margin-left: 4px;
            text-transform: uppercase;
        }

        .nav-cta {
            background: rgba(255, 106, 0, 0.12);
            border: 1px solid var(--border-focus);
            color: var(--primary-orange) !important;
            padding: 8px 18px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-cta:hover {
            background: var(--primary-gradient);
            color: #fff !important;
            border-color: transparent;
            box-shadow: 0 0 20px var(--glow-color);
            transform: translateY(-2px);
        }

        /* Hero Common */
        .hero {
            min-height: 85vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 140px 8% 60px 8%;
            position: relative;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 20px;
            background: rgba(255, 106, 0, 0.12);
            border: 1px solid var(--border-focus);
            border-radius: 50px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--primary-orange);
            margin-bottom: 26px;
            box-shadow: 0 0 25px rgba(255, 106, 0, 0.15);
            animation: pulse-glow 2.5s infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 15px rgba(255, 106, 0, 0.15); }
            50% { box-shadow: 0 0 30px rgba(255, 106, 0, 0.4); }
        }

        .hero h1 {
            font-size: clamp(34px, 5.2vw, 64px);
            font-weight: 900;
            line-height: 1.18;
            letter-spacing: -1.2px;
            margin-bottom: 22px;
            max-width: 980px;
        }

        .hero h1 span.gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p.lead {
            font-size: clamp(16px, 1.8vw, 19px);
            color: var(--text-secondary);
            max-width: 760px;
            margin-bottom: 36px;
            line-height: 1.65;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .cta-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            margin-bottom: 36px;
        }

        .btn-download-primary {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 18px;
            font-weight: 800;
            padding: 17px 44px;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 8px 35px var(--glow-color);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-download-primary:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 45px rgba(255, 106, 0, 0.7);
            color: #fff;
        }

        .btn-glass {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-subtle);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            padding: 16px 32px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-glass:hover {
            background: rgba(255, 106, 0, 0.12);
            border-color: var(--border-focus);
            color: var(--primary-orange);
            transform: translateY(-2px);
        }

        .btn-subinfo {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .btn-subinfo span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .device-pills {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            max-width: 820px;
            margin-top: 10px;
        }

        .pill {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-subtle);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pill i {
            color: var(--primary-orange);
        }

        /* Content Categories Showcase Grid (Index Only) */
        .section-showcase {
            padding: 20px 8% 60px 8%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .showcase-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
        }

        .showcase-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 22px;
            padding: 32px 28px;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            transition: all 0.35s ease;
        }

        .showcase-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-gradient);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .showcase-card:hover {
            transform: translateY(-8px);
            border-color: rgba(255, 106, 0, 0.4);
            background: var(--bg-card-hover);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.5), 0 0 25px rgba(255, 106, 0, 0.12);
        }

        .showcase-card:hover::before {
            opacity: 1;
        }

        .showcase-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            background: rgba(255, 106, 0, 0.12);
            color: var(--primary-orange);
            margin-bottom: 16px;
            width: fit-content;
        }

        .showcase-card h3 {
            font-size: 21px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .showcase-card h3 i.arrow {
            font-size: 16px;
            color: var(--primary-orange);
            transition: transform 0.3s ease;
        }

        .showcase-card:hover h3 i.arrow {
            transform: translateX(6px);
        }

        .showcase-card p {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .showcase-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .showcase-subtag {
            font-size: 11.5px;
            padding: 4px 11px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.05);
            color: #cbd5e1;
        }

        /* Highlights Strip */
        .highlights-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 0 8% 60px 8%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .highlight-item {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .highlight-item:hover {
            border-color: var(--border-focus);
            transform: translateY(-4px);
        }

        .highlight-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: rgba(255, 106, 0, 0.12);
            color: var(--primary-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            border: 1px solid rgba(255, 106, 0, 0.2);
        }

        .highlight-text h4 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #fff;
        }

        .highlight-text p {
            font-size: 13px;
            color: var(--text-secondary);
        }

        /* Features Section */
        .section-features {
            padding: 70px 8%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-tag {
            color: var(--primary-orange);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
            display: inline-block;
        }

        .section-header h2 {
            font-size: clamp(28px, 3.8vw, 44px);
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 14px;
            color: #fff;
        }

        .section-header p {
            color: var(--text-secondary);
            font-size: 16px;
            max-width: 650px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 24px;
        }

        .feature-box {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 32px 26px;
            backdrop-filter: blur(14px);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-box:hover {
            transform: translateY(-6px);
            border-color: var(--border-focus);
            background: var(--bg-card-hover);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.4), 0 0 25px rgba(255, 106, 0, 0.08);
        }

        .feature-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .feature-icon-box {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: rgba(255, 106, 0, 0.1);
            color: var(--primary-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            border: 1px solid rgba(255, 106, 0, 0.2);
        }

        .feature-tag {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-subtle);
        }

        .feature-tag.hot {
            background: rgba(255, 106, 0, 0.15);
            color: var(--primary-orange);
            border-color: var(--border-focus);
        }

        .feature-box h3 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
            color: #fff;
        }

        .feature-box p {
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.6;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Content Cards Grid (for SEO Subpages) */
        .content-catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 24px;
            margin: 40px 0 60px 0;
        }

        .catalog-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .catalog-card:hover {
            transform: translateY(-6px);
            border-color: var(--border-focus);
            box-shadow: 0 16px 32px rgba(255, 106, 0, 0.15);
            background: var(--bg-card-hover);
        }

        .catalog-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .catalog-pill {
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.06);
            color: #cbd5e1;
            font-weight: 600;
        }

        .catalog-pill.accent {
            background: rgba(255, 106, 0, 0.15);
            color: var(--primary-orange);
            border: 1px solid var(--border-focus);
        }

        .catalog-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .catalog-card p {
            font-size: 0.88rem;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .catalog-meta {
            font-size: 0.78rem;
            color: #64748b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .catalog-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 16px;
            border-radius: 12px;
            background: rgba(255, 106, 0, 0.12);
            border: 1px solid var(--border-focus);
            color: var(--primary-orange);
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .catalog-cta-btn:hover {
            background: var(--primary-gradient);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 0 15px var(--glow-color);
        }

        /* Rich Article Section */
        .seo-article-block {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 24px;
            padding: 44px;
            margin: 50px auto;
            max-width: 1200px;
            line-height: 1.8;
            color: #94a3b8;
        }

        .seo-article-block h2 {
            color: #fff;
            font-size: 1.85rem;
            margin-bottom: 18px;
            font-weight: 800;
        }

        .seo-article-block h3 {
            color: #f1f5f9;
            font-size: 1.3rem;
            margin: 28px 0 12px;
            font-weight: 700;
        }

        .seo-article-block p {
            margin-bottom: 16px;
            font-size: 15px;
        }

        .seo-article-block ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .seo-article-block ul li {
            margin-bottom: 8px;
        }

        .seo-article-block ul li strong {
            color: #fff;
        }

        /* Android TV Highlight Banner */
        .section-tv {
            padding: 60px 8%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .tv-banner {
            background: linear-gradient(135deg, rgba(255, 106, 0, 0.12), rgba(255, 140, 0, 0.05));
            border: 1px solid var(--border-focus);
            border-radius: 26px;
            padding: 48px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .tv-banner-text h3 {
            font-size: clamp(24px, 3vw, 36px);
            font-weight: 900;
            margin-bottom: 16px;
            line-height: 1.25;
            color: #fff;
        }

        .tv-banner-text p {
            color: var(--text-secondary);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .tv-banner-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .tv-banner-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14.5px;
            color: #e2e8f0;
        }

        .tv-banner-features li i {
            color: var(--primary-orange);
        }

        /* Install Steps */
        .section-install {
            padding: 70px 8%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .step-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 32px 24px;
            position: relative;
        }

        .step-number {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-gradient);
            color: #fff;
            font-weight: 900;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .step-card h4 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #fff;
        }

        .step-card p {
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.55;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Changelog */
        .section-changelog {
            padding: 50px 8% 70px 8%;
            max-width: 900px;
            margin: 0 auto;
        }

        .changelog-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 36px 30px;
            backdrop-filter: blur(14px);
        }

        .changelog-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-subtle);
            margin-bottom: 24px;
        }

        .changelog-top h3 {
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }

        .changelog-top span.version {
            background: rgba(255, 106, 0, 0.15);
            color: var(--primary-orange);
            border: 1px solid var(--border-focus);
            padding: 4px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 13px;
        }

        .changelog-list {
            list-style: none;
        }

        .changelog-list li {
            position: relative;
            padding-left: 28px;
            margin-bottom: 14px;
            color: var(--text-secondary);
            font-size: 14.5px;
            line-height: 1.55;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .changelog-list li::before {
            content: "\f058";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 1px;
            color: var(--primary-orange);
            font-size: 15px;
        }

        /* FAQ */
        .section-faq {
            padding: 50px 8% 90px 8%;
            max-width: 900px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            margin-bottom: 14px;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .faq-question {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            color: #fff;
        }

        .faq-question i {
            color: var(--primary-orange);
            transition: transform 0.3s ease;
        }

        .faq-answer {
            padding: 0 24px 20px 24px;
            color: var(--text-secondary);
            font-size: 14.5px;
            line-height: 1.6;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: none;
        }

        .faq-item.active {
            border-color: var(--border-focus);
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        /* Bottom CTA Banner */
        .bottom-cta-wrap {
            max-width: 1200px;
            margin: 30px auto 70px auto;
            padding: 0 8%;
            text-align: center;
        }

        .bottom-cta-box {
            background: linear-gradient(135deg, rgba(255, 106, 0, 0.15), rgba(20, 20, 26, 0.85));
            border: 1px solid var(--border-focus);
            border-radius: 28px;
            padding: 50px 30px;
            position: relative;
            overflow: hidden;
        }

        .bottom-cta-box h2 {
            font-size: clamp(24px, 3.2vw, 36px);
            font-weight: 900;
            margin-bottom: 16px;
            color: #fff;
        }

        .bottom-cta-box p {
            color: #cbd5e1;
            font-size: 16px;
            max-width: 620px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--border-subtle);
            padding: 60px 8% 40px 8%;
            color: var(--text-muted);
            font-size: 14px;
            background: rgba(8, 8, 10, 0.98);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto 40px auto;
        }

        .footer-col h4 {
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 10px;
        }

        .footer-col ul li a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.2s ease;
            font-size: 13.5px;
        }

        .footer-col ul li a:hover {
            color: var(--primary-orange);
        }

        .footer-desc {
            color: var(--text-secondary);
            font-size: 13.5px;
            line-height: 1.6;
            margin-top: 12px;
            max-width: 320px;
        }

        .seo-keywords-tagcloud {
            max-width: 1400px;
            margin: 0 auto 30px auto;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }

        .seo-tag-link {
            font-size: 12px;
            color: #64748b;
            text-decoration: none;
            padding: 4px 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            transition: all 0.2s ease;
        }

        .seo-tag-link:hover {
            color: var(--primary-orange);
            background: rgba(255, 106, 0, 0.08);
            border-color: var(--border-focus);
        }

        footer p.disclaimer {
            max-width: 800px;
            margin: 20px auto 0 auto;
            text-align: center;
            font-size: 12px;
            line-height: 1.6;
            color: #55575e;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .tv-banner {
                grid-template-columns: 1fr;
                padding: 32px 24px;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 14px 5%;
            }
            nav {
                display: none;
            }
            .hero {
                padding: 120px 5% 50px 5%;
            }
            .section-showcase,
            .highlights-strip,
            .section-features,
            .section-tv,
            .section-install,
            .section-changelog,
            .section-faq,
            .bottom-cta-wrap {
                padding-left: 5%;
                padding-right: 5%;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .btn-download-primary, .btn-glass {
                width: 100%;
                justify-content: center;
                padding: 16px 24px;
                font-size: 17px;
            }
        }

    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <a href="index.html" class="logo-wrap">
            <div class="logo-icon">
                <i class="fa-solid fa-play"></i>
            </div>
            <div class="logo-text">Seyir<span>Kutusu</span></div>
        </a>
        <nav>
            <a href="film-dizi-izle.html" class="">Film & Dizi İzle</a>
            <a href="kisa-diziler.html" class="">Kısa Diziler <span class="nav-badge">Reels</span></a>
            <a href="kore-dizileri.html" class="">Kore Dizileri</a>
            <a href="index.html#ozellikler">Özellikler</a>
            <a href="index.html#tv">Android TV</a>
            <a href="index.html#kurulum">Kurulum</a>
            <a href="index.html#degisiklikler">Yenilikler</a>
            <a href="index.html#sss">SSS</a>
            <a href="https://josephmckennedy.github.io/sk-app-update/app-release.apk" class="nav-cta" id="navDownloadBtn">
                <i class="fa-solid fa-download"></i> İndir (APK)
            </a>
        </nav>
    </header>


    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-badge" id="heroBadge">
            <i class="fa-solid fa-sparkles"></i>
            <span>Son Sürüm: v<span id="heroVerBadge">12.6</span> Yayınlandı</span>
        </div>

        <h1>
            Film & Dizi, Kısa Reels, Kore Dramaları<br>
            <span class="gradient">Özgür ve Kesintisiz Sinema Deneyimi</span>
        </h1>

        <p class="lead">
            Vizyon filmlerinden ödüllü yabancı dizilere, dikey reels dizilerden popüler K-Drama ve animelere kadar hepsi elinizin altında. Seyir-Ci profili oluşturup film/dizi önerileri paylaşın, kesintisiz koleksiyonlar hazırlayın ve sinema dünyasındaki tüm gelişmeleri ana sayfada anlık takip edin.
        </p>

        <div class="cta-container">
            <a href="https://josephmckennedy.github.io/sk-app-update/app-release.apk" class="btn-download-primary" id="mainDownloadBtn">
                <i class="fa-solid fa-download"></i>
                <span>Hemen APK İndir (v<span id="heroVer">12.6</span>)</span>
            </a>
            <div class="btn-subinfo">
                <span><i class="fa-solid fa-shield-halved" style="color:#00e676"></i> %100 Güvenli & Ücretsiz</span>
                <span>•</span>
                <span><i class="fa-solid fa-bolt" style="color:#ff6a00"></i> Akıllı Hız Motoru</span>
                <span>•</span>
                <span><i class="fa-brands fa-android" style="color:#29b6f6"></i> Android & TV</span>
            </div>
        </div>

        <!-- Uyumlu Cihazlar -->
        <div class="device-pills">
            <div class="pill"><i class="fa-solid fa-tv"></i> Android TV</div>
            <div class="pill"><i class="fa-solid fa-layer-group"></i> Google TV</div>
            <div class="pill"><i class="fa-solid fa-box"></i> Mi Box & TV Box</div>
            <div class="pill"><i class="fa-solid fa-mobile-screen"></i> Akıllı Telefon</div>
            <div class="pill"><i class="fa-solid fa-tablet-screen-button"></i> Tablet</div>
            <div class="pill"><i class="fa-solid fa-gamepad"></i> Kumanda Odaklı (D-Pad)</div>
        </div>
    </section>

    <!-- Öne Çıkan Kategoriler Vitrini  -->
    <section class="section-showcase">
        <div class="showcase-grid">
            <!-- Film & Dizi -->
            <a href="film-dizi-izle.html" class="showcase-card">
                <div>
                    <div class="showcase-badge"><i class="fa-solid fa-clapperboard"></i> Full HD Sinema & Dizi</div>
                    <h3>Film & Dizi İzle <i class="fa-solid fa-arrow-right arrow"></i></h3>
                    <p>
                        Vizyondaki en yeni filmler ve reyting rekoru kıran yabancı diziler. Tek tıkla Android TV'ye aktarım, çoklu kaynak hız yarışı ve otomatik Türkçe dublaj/altyazı.
                    </p>
                </div>
                <div class="showcase-tags">
                    <span class="showcase-subtag">1080p Full HD</span>
                    <span class="showcase-subtag">İzleme Partisi</span>
                    <span class="showcase-subtag">Akıllı Öneri Zarı</span>
                    <span class="showcase-subtag">Çevrimdışı İndirme</span>
                </div>
            </a>

            <!-- Kısa Reels Dizileri -->
            <a href="kisa-diziler.html" class="showcase-card">
                <div>
                    <div class="showcase-badge"><i class="fa-solid fa-film"></i> Trend Reels Dizileri</div>
                    <h3>Kısa Diziler (Reels) <i class="fa-solid fa-arrow-right arrow"></i></h3>
                    <p>
                        Dikey formatta bağımlılık yaratan 1-2 dakikalık mini dramalar. Tek kaydırmayla bölüm geçişleri, Türkçe dublaj seçeneği ve TV'ye yansıtma desteği.
                    </p>
                </div>
                <div class="showcase-tags">
                    <span class="showcase-subtag">Diyarların Efendisi</span>
                    <span class="showcase-subtag">Ejderhaya Yakalandım</span>
                    <span class="showcase-subtag">Dileklerin Efendisi</span>
                    <span class="showcase-subtag">Gizli Varisin Dönüşü</span>
                </div>
            </a>

            <!-- Kore Dramaları -->
            <a href="kore-dizileri.html" class="showcase-card">
                <div>
                    <div class="showcase-badge"><i class="fa-solid fa-heart"></i> Popüler K-Drama Dünyası</div>
                    <h3>Kore Dizileri (K-Drama) <i class="fa-solid fa-arrow-right arrow"></i></h3>
                    <p>
                        Romantik komediden intikam ve gerilime en popüler Kore dizileri. Türkçe dublaj, senkron altyazı ve görsel yeşil bölüm takip sistemiyle.
                    </p>
                </div>
                <div class="showcase-tags">
                    <span class="showcase-subtag">Queen of Tears</span>
                    <span class="showcase-subtag">Crash Landing on You</span>
                    <span class="showcase-subtag">Squid Game</span>
                    <span class="showcase-subtag">Vincenzo</span>
                </div>
            </a>
        </div>
    </section>

    <!-- Highlights 3'lü Şerit -->
    <div class="highlights-strip">
        <div class="highlight-item">
            <div class="highlight-icon">
                <i class="fa-solid fa-tv"></i>
            </div>
            <div class="highlight-text">
                <h4>Tek Tıkla TV'ye Aktarım</h4>
                <p>Telefonda bul, tek dokunuşla salondaki TV ekranında anında oynat.</p>
            </div>
        </div>
        <div class="highlight-item">
            <div class="highlight-icon">
                <i class="fa-solid fa-bolt-lightning"></i>
            </div>
            <div class="highlight-text">
                <h4>Çoklu Kaynak Hız Yarışı</h4>
                <p>Milisaniyede en hızlı ve kaliteli sunucuyu bularak donmayı engeller.</p>
            </div>
        </div>
        <div class="highlight-item">
            <div class="highlight-icon">
                <i class="fa-solid fa-cloud-arrow-down"></i>
            </div>
            <div class="highlight-text">
                <h4>Çevrimdışı İndirme</h4>
                <p>İnternetsiz ortamlarda tüm altyazılarıyla birlikte keyifle izleyin.</p>
            </div>
        </div>
    </div>

    <!-- Özellikler Bölümü -->
    <section class="section-features" id="ozellikler">
        <div class="section-header">
            <span class="section-tag">Neler Sunuyoruz?</span>
            <h2>Seyir Deneyiminizi Zirveye Taşıyan Detaylar</h2>
            <p>Android telefon, tablet ve televizyonlar için sıfırdan inşa edilmiş akıllı medya çözümü.</p>
        </div>

        <div class="features-grid">
            <!-- 1: Seyir-Ci Sosyal Ağı & Profil -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <span class="feature-tag hot">Yeni Topluluk 🔥</span>
                </div>
                <h3>Seyir-Ci Sosyal Ağı & Profil</h3>
                <p>Seyir-Ci topluluğu aktif! Profilinizde izlediğiniz, o an izlemekte olduğunuz veya beğendiğiniz içerikleri herkese açık hale getirebilir, diğer Seyir-Ci'leri takip edebilirsiniz. "Gizlilik Ayarları" paneli ile tüm otomatik paylaşımlar sizin tam kontrolünüzdedir.</p>
            </div>

            <!-- 2: Film, Dizi & Anime Paylaşımı -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-share-nodes"></i>
                    </div>
                    <span class="feature-tag hot">Öneri & Etiket 💬</span>
                </div>
                <h3>Film, Dizi & Anime Paylaşımı</h3>
                <p>Düşüncelerinizi paylaşırken dilediğiniz yapımı kart şeklinde gönderinize etiketleyin. Karta tıklayanlar anında yapımın detayına gidebilir; favori repliklerinizi, favori yapımlarınızı ve sinema tavsiyelerinizi toplulukla buluşturun.</p>
            </div>

            <!-- 3: Kesintisiz Koleksiyon Sistemi -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <span class="feature-tag hot">Kesintisiz Seyir 🎬</span>
                </div>
                <h3>Kesintisiz Koleksiyon Sistemi</h3>
                <p>Koleksiyonlar listelerden çok farklıdır! İster kendi oluşturduğunuz, ister diğer Seyir-Ci'lerin herkese açık koleksiyonlarındaki tüm içerikleri (filmler, diziler, animeler) oynatıcıdan hiç çıkmadan tek bir oynatma akışıyla baştan sona kesintisiz izleyebilirsiniz.</p>
            </div>

            <!-- 4: Sinema Dünyası & Canlı Haberler -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-newspaper"></i>
                    </div>
                    <span class="feature-tag">Anlık Vizyon 📰</span>
                </div>
                <h3>Sinema Dünyası & Canlı Haberler</h3>
                <p>Sinema ve dizi dünyasındaki en son gelişmeleri, vizyona girecek yapımları, yeni sezon duyurularını ve trend haberleri artık ana sayfadan anlık olarak takip edebilir, sinemanın nabzını doğrudan tutabilirsiniz.</p>
            </div>

            <!-- 5: TV'ye Aktarım -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-tv"></i>
                    </div>
                    <span class="feature-tag hot">Büyük Rahatlık</span>
                </div>
                <h3>Tek Tıkla TV'ye Aktarım</h3>
                <p>Kumandadan harf aramakla vakit kaybetmeyin! Telefondan istediğiniz içeriği seçip 'TV'ye Gönder'e basın. SeyirKutusu Android TV ekranında anında oynatmaya hazır olsun.</p>
            </div>

            <!-- 2: Hız Yarışı Motoru -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-bolt-lightning"></i>
                    </div>
                    <span class="feature-tag hot">Zero-Lag Motor</span>
                </div>
                <h3>Çoklu Kaynak Hız Yarışı</h3>
                <p>Onlarca alternatif video kaynağını milisaniyeler içinde test eder, en hızlı ve en yüksek kaliteli akışı otomatik seçerek donmasız seyir sağlar.</p>
            </div>

            <!-- 3: Otomatik Dublaj & Altyazı -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-closed-captioning"></i>
                    </div>
                    <span class="feature-tag">Stüdyo Kalitesi</span>
                </div>
                <h3>Otomatik Altyazı & Dublaj</h3>
                <p>Türkçe dublaj ve orijinal ses kanalları arasında tek tıkla geçiş yapın. SubDL ve OpenSubtitles entegrasyonuyla tüm dillerde senkron altyazılar emrinizde.</p>
            </div>

            <!-- 4: Görsel Bölüm Takibi -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-eye" style="color: #ff6a00;"></i>
                    </div>
                    <span class="feature-tag">Akıllı Takip</span>
                </div>
                <h3>Görsel Bölüm Takip (Yeşil İşaret)</h3>
                <p>İzlediğiniz film ve dizi bölümleri otomatik olarak yeşil simgeyle damgalanır. Tek dosyada senkronize edilen bulut hafızasıyla hiçbir cihazda nerede kaldığınız kaybolmaz.</p>
            </div>

            <!-- 5: Düşük Donanım Modu -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <span class="feature-tag hot">Hızlı Mod ⚡</span>
                </div>
                <h3>Düşük Donanım Modu (TV Box Hızlı Performans)</h3>
                <p>Eski TV Box'lar ve giriş seviyesi cihazlarda arka plan yüklerini minimuma indirir, RAM kullanımını sıfırlayarak 1080p videoları yağ gibi akıcı oynatır.</p>
            </div>

            <!-- 6: İzleme Partisi & Akıllı Öneri Zarı -->
            <div class="feature-box">
                <div class="feature-top">
                    <div class="feature-icon-box">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <span class="feature-tag">Sosyal</span>
                </div>
                <h3>İzleme Partisi & Şans Zarı</h3>
                <p>Uzaklardaki arkadaşlarınızla senkronize oda kurarak birlikte izleyin. Ne izleyeceğinizi bilemediğinizde yapay zeka destekli şans zarı zevkinize uygun öneriler sunar.</p>
            </div>
        </div>
    </section>

    <!-- TV Özellikleri Bölümü -->
    <section class="section-tv" id="tv">
        <div class="tv-banner">
            <div class="tv-banner-text">
                <span class="section-tag">Büyük Ekranda Konfor</span>
                <h3>Android TV İçin Baştan Sona Optimize</h3>
                <p>
                    SeyirKutusu, standart mobil uygulamaların televizyona zorla uydurulmuş hali değildir. D-Pad kumanda navigasyonu, donmayan video hız motoru ve telefondan tek tıkla TV'ye aktarım desteğiyle salonunuzu sinema salonuna çevirir.
                </p>
                <ul class="tv-banner-features">
                    <li><i class="fa-solid fa-check-circle"></i> Android TV, Google TV, Mi Box ve Fire TV tam uyumu</li>
                    <li><i class="fa-solid fa-check-circle"></i> Telefondan 'TV'ye Gönder' ile anında senkron başlatma</li>
                    <li><i class="fa-solid fa-check-circle"></i> Kumanda yön ve OK tuşlarıyla yağ gibi kayan gezinme</li>
                    <li><i class="fa-solid fa-check-circle"></i> Düşük donanımlı TV Box'lar için Hızlı Performans Modu</li>
                </ul>
            </div>
            <div style="text-align: center;">
                <div style="background: rgba(0,0,0,0.5); border: 1px solid var(--border-subtle); border-radius: 20px; padding: 32px; display: inline-block;">
                    <i class="fa-solid fa-display" style="font-size: 76px; color: var(--primary-orange); margin-bottom: 18px;"></i>
                    <h4 style="font-size: 20px; font-weight: 800; margin-bottom: 8px; color: #fff;">Salonunuzun Eğlence Kutusu</h4>
                    <p style="color: var(--text-secondary); font-size: 13.5px; max-width: 280px; margin: 0 auto 20px;">
                        Google Play hesabınız olmadan doğrudan APK ile saniyeler içinde kurun.
                    </p>
                    <a href="#kurulum" class="btn-download-primary" style="padding: 12px 28px; font-size: 15px;">
                        <i class="fa-solid fa-book"></i> TV Kurulum Rehberi
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Kurulum Rehberi -->
    <section class="section-install" id="kurulum">
        <div class="section-header">
            <span class="section-tag">Nasıl Yüklenir?</span>
            <h2>3 Basit Adımda Seyire Başlayın</h2>
            <p>Android cihazınıza yüklemek ve saniyeler içinde film, dizi ve reels dünyasına adım atmak çok kolay.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h4>APK Dosyasını İndirin</h4>
                <p>Yukarıdaki veya aşağıdaki "Hemen İndir" butonuna tıklayarak en güncel SeyirKutusu kurulum paketini cihazınıza indirin.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h4>Bilinmeyen Kaynaklara İzin Verin</h4>
                <p>Tarayıcınız veya dosya yöneticinizin kurulum iznini (Güvenlik ayarlarından "Bilinmeyen Kaynaklar") bir defaya mahsus onaylayın.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h4>Yükleyin ve Keyfini Çıkarın</h4>
                <p>İndirilen dosyaya dokunup "Yükle" deyin. TV kullanıcıları flash bellek veya <em>Send Files to TV</em> uygulamasıyla TV'ye rahatça gönderebilir.</p>
            </div>
        </div>
    </section>

    <!-- Sürüm Notları (Changelog) -->
    <section class="section-changelog" id="degisiklikler">
        <div class="changelog-card">
            <div class="changelog-top">
                <h3><i class="fa-solid fa-code-branch" style="color:var(--primary-orange)"></i> Sürüm Yenilikleri</h3>
                <span class="version" id="versionTag">v12.6</span>
            </div>
            <ul class="changelog-list" id="changelogList">
                <li><strong>Seyir-Ci Sosyal Ağı & Profil:</strong> Profil aktivitelerini herkese açık yapabilme, diğer Seyir-Ci'leri takip etme ve detaylı Gizlilik Ayarları paneli.</li>
                <li><strong>Film, Dizi & Anime Paylaşımı:</strong> Gönderilerde dilediğiniz yapımı kart olarak etiketleyip topluluğa doğrudan tavsiye ve inceleme paylaşma.</li>
                <li><strong>Kesintisiz Koleksiyon Sistemi:</strong> Listelerden bağımsız, eklenen tüm içerikleri baştan sona kesintisiz sırayla oynatan özel koleksiyon motoru.</li>
                <li><strong>Sinema Dünyası & Haberler:</strong> Vizyon duyuruları, fragman haberleri ve sinema gelişmelerini ana sayfada canlı takip etme.</li>
                <li><strong>Tek Tıkla TV'ye Aktarım:</strong> Telefondaki "TV'ye Gönder" butonuyla içeriği doğrudan Android TV'de anında başlatma.</li>
                <li><strong>Çoklu Kaynak Hız Yarışı Motoru:</strong> Alternatif kaynaklar arasında en hızlı olanı otomatik seçip takılmadan açma.</li>
                <li><strong>Otomatik Dublaj & Altyazı Motoru:</strong> SubDL ve OpenSubtitles entegrasyonuyla stüdyo dublaj ve senkron altyazı.</li>
                <li><strong>Düşük Donanım Modu:</strong> Eski TV Box modelleri ve telefonlar için sıfır donma hızlı performans optimizasyonu.</li>
            </ul>
        </div>
    </section>

    <!-- SSS -->
    <section class="section-faq" id="sss">
        <div class="section-header">
            <span class="section-tag">Merak Edilenler</span>
            <h2>Sıkça Sorulan Sorular</h2>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Seyir-Ci profili ve gizlilik ayarları nasıl çalışır?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                Seyir-Ci sistemi ile profilinizi herkese açık hale getirebilir, izlediğiniz yapımları, beğenilerinizi ve gönderilerinizi diğer kullanıcılarla paylaşabilirsiniz. Profil düzenleme ekranındaki "Gizlilik Ayarları" sayesinde hangi aktivitelerinizin (İzleniyor, İzlendi, Beğeni) akışta görüneceğini tamamen siz belirlersiniz. Varsayılan olarak profiliniz gizli kalır ve tüm kontrol sizdedir.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Koleksiyonlar ile normal listeler arasındaki fark nedir?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                Normal listeler yalnızca favori veya izlemek istediğiniz yapımları saklamak içindir. Koleksiyonlar ise sinematik bir oynatma akışı sunar; koleksiyonu başlattığınızda içindeki tüm filmler, diziler veya animeler oynatıcıdan hiç çıkmanıza gerek kalmadan baştan sona otomatik sırayla kesintisiz oynatılır.
            </div>
        </div>
        <div class="faq-item active">
            <div class="faq-question">
                <span>SeyirKutusu televizyonumda çalışır mı?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                Evet! Android TV, Google TV, Xiaomi Mi Box, Next, Fire TV Stick ve tüm Android tabanlı televizyon modelleriyle tam uyumludur. Kumandanızın yön ve OK tuşlarıyla yağ gibi kayan özel TV arayüzüne sahiptir.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Tek tıkla TV'ye aktarım nasıl çalışır?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                Telefonunuzda ve Android TV'nizde aynı SeyirKutusu hesabıyla oturum açtığınızda; telefonunuzdan herhangi bir film, dizi veya kısa dizinin detayına girip "TV'ye Gönder" butonuna dokunmanız yeterlidir. TV ekranınızda içerik anında açılır.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Kısa Dizi (Reels) bölümü nedir?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                Popüler dikey mini dizilerin yer aldığı bölümdür. 1-2 dakikalık sürükleyici bölümlerden oluşur ve TikTok/Reels tarzı parmağınızı kaydırarak sonraki bölüme geçebilirsiniz.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Uygulama ücretli mi? Abonelik gerekiyor mu?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                Hayır, SeyirKutusu tamamen ücretsizdir. Herhangi bir abonelik veya kart bilgisi gerektirmez.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>İndirdiğim film veya dizileri internetsiz nasıl izleyebilirim?</span>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                İçerik detayında indirme butonuna dokunup cihazınıza kaydettikten sonra, mobil veri ve Wi-Fi kapalı olsa dahi "İndirmeler" sekmesinden tüm altyazılarıyla birlikte izleyebilirsiniz.
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <a href="index.html" class="logo-wrap" style="margin-bottom: 12px;">
                    <div class="logo-icon"><i class="fa-solid fa-play"></i></div>
                    <div class="logo-text">Seyir<span>Kutusu</span></div>
                </a>
                <p class="footer-desc">
                    Film, dizi, dikey mini reels dizileri ve popüler Kore dramalarını tek ekranda buluşturan akıllı Android ve Android TV medya platformu.
                </p>
            </div>

            <div class="footer-col">
                <h4>Sayfalar & İçerikler</h4>
                <ul>
                    <li><a href="film-dizi-izle.html">Film & Dizi İzle</a></li>
                    <li><a href="kisa-diziler.html">Kısa Diziler (Reels)</a></li>
                    <li><a href="kore-dizileri.html">Kore Dizileri (K-Drama)</a></li>
                    <li><a href="index.html#tv">Android TV Arayüzü</a></li>
                    <li><a href="index.html#ozellikler">Tüm Özellikler</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Popüler Aramalar</h4>
                <ul>
                    <li><a href="film-dizi-izle.html">1080p Film İzle</a></li>
                    <li><a href="film-dizi-izle.html">Yabancı Dizi İzle</a></li>
                    <li><a href="kisa-diziler.html">Diyarların Efendisi İzle</a></li>
                    <li><a href="kisa-diziler.html">Ejderhaya Yakalandım İzle</a></li>
                    <li><a href="kore-dizileri.html">Queen of Tears İzle</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Topluluk & Destek</h4>
                <ul>
                    <li><a href="https://forum.sinetech.tr/harici-link?to=aHR0cHM6Ly9zZXlpcmt1dHVzdS5zcGFjZQ==" target="_blank" rel="noopener"><i class="fa-solid fa-comments"></i> Sinetech Forum</a></li>
                    <li><a href="index.html#kurulum"><i class="fa-solid fa-book-open"></i> Kurulum Kılavuzu</a></li>
                    <li><a href="index.html#sss"><i class="fa-solid fa-circle-question"></i> SSS</a></li>
                </ul>
            </div>
        </div>

        <!-- SEO Anahtar Kelimeler Etiket Bulutu -->
        <div class="seo-keywords-tagcloud">
            <a href="film-dizi-izle.html" class="seo-tag-link">film izle</a>
            <a href="film-dizi-izle.html" class="seo-tag-link">dizi izle</a>
            <a href="film-dizi-izle.html" class="seo-tag-link">hd film izle</a>
            <a href="film-dizi-izle.html" class="seo-tag-link">türkçe dublaj film izle</a>
            <a href="film-dizi-izle.html" class="seo-tag-link">yabancı dizi izle</a>
            <a href="film-dizi-izle.html" class="seo-tag-link">android tv film apk</a>
            <a href="kisa-diziler.html" class="seo-tag-link">kısa dizi izle</a>
            <a href="kisa-diziler.html" class="seo-tag-link">drama reels izle</a>
            <a href="kisa-diziler.html" class="seo-tag-link">dikey dizi izle</a>
            <a href="kisa-diziler.html" class="seo-tag-link">diyarların efendisi</a>
            <a href="kisa-diziler.html" class="seo-tag-link">ejderhaya yakalandım</a>
            <a href="kisa-diziler.html" class="seo-tag-link">dileklerin efendisi</a>
            <a href="kisa-diziler.html" class="seo-tag-link">gizli varisin dönüşü</a>
            <a href="kore-dizileri.html" class="seo-tag-link">kore drama izle</a>
            <a href="kore-dizileri.html" class="seo-tag-link">kore dizileri izle</a>
            <a href="kore-dizileri.html" class="seo-tag-link">queen of tears izle</a>
            <a href="kore-dizileri.html" class="seo-tag-link">crash landing on you izle</a>
            <a href="index.html" class="seo-tag-link">seyirkutusu apk indir</a>
        </div>

        <p style="text-align:center;">&copy; 2026 <strong>SeyirKutusu</strong>. Tüm Hakları Saklıdır.</p>
        <p class="disclaimer">
            SeyirKutusu üçüncü taraf açık internet kaynaklarından içerik derleyen bir medya istemcisidir. Sunucularında hiçbir video veya telifli dosya barındırmaz.
        </p>
    </footer>

    <!-- Canlı Güncelleme Çekici & Akordiyon JS -->
    <script>
        // SSS Accordion
        document.querySelectorAll('.faq-question').forEach(q => {
            q.addEventListener('click', () => {
                const item = q.parentElement;
                item.classList.toggle('active');
            });
        });

        // GitHub üzerinden en son sürüm ve APK linkini anlık doğrulama
        const UPDATE_JSON_URL = 'https://raw.githubusercontent.com/JosephMCKennedy/sk-app-update/refs/heads/main/update.json';

        async function syncLatestVersion() {
            try {
                const res = await fetch(UPDATE_JSON_URL);
                if (res.ok) {
                    const data = await res.json();
                    if (data.versionName) {
                        const vBadge = document.getElementById('heroVerBadge');
                        if (vBadge) vBadge.innerText = data.versionName;
                        
                        const hVer = document.getElementById('heroVer');
                        if (hVer) hVer.innerText = data.versionName;

                        const vTag = document.getElementById('versionTag');
                        if (vTag) vTag.innerText = `v${data.versionName}`;
                    }
                    if (data.apkUrl) {
                        const mBtn = document.getElementById('mainDownloadBtn');
                        if (mBtn) mBtn.href = data.apkUrl;
                        const nBtn = document.getElementById('navDownloadBtn');
                        if (nBtn) nBtn.href = data.apkUrl;
                    }
                }
            } catch (err) {
                console.log('Update sync offline or skipped');
            }
        }

        window.addEventListener('DOMContentLoaded', syncLatestVersion);
    </script>

</body>
</html>
