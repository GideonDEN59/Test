<!DOCTYPE html>

<?php
session_start();

include_once 'apply_settings.php';
include_once 'languages.php';
applySettings();

$current_language = $_SESSION['settings']['language'] ?? 'ru';
include_once 'apply_settings.php';
applySettings();

$username = $_SESSION['username'] ?? null;

// Сообщения от create_admin.php
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'admin_created') {
        echo "<script>
            alert('✅ АДМИН УСПЕШНО СОЗДАН!\\n\\n📌 Логин: admin\\n🔑 Пароль: admin123\\n\\n➡️ Теперь вы можете войти в админ-панель');
            console.log('✅ Админ создан');
        </script>";
    }
    if ($_GET['msg'] == 'admin_updated') {
        echo "<script>
            alert('✅ ПОЛЬЗОВАТЕЛЬ admin ТЕПЕРЬ АДМИН!\\n\\n📌 Логин: admin\\n🔑 Пароль: admin123');
        </script>";
    }
    if ($_GET['msg'] == 'admin_exists') {
        $admin_name = $_GET['admin_name'] ?? 'admin';
        echo "<script>
            alert('⚠️ АДМИН УЖЕ СУЩЕСТВУЕТ!\\n\\n👤 Логин: " . addslashes($admin_name) . "\\n🔑 Пароль: admin123\\n\\n➡️ Используйте эти данные для входа в админ-панель');
        </script>";
    }
}
if (isset($_GET['error'])) {
    echo "<script>
        alert('❌ ОШИБКА: " . addslashes($_GET['error']) . "\\n\\nПроверьте подключение к базе данных');
    </script>";
}

// Данные для профиля
$user_level = 27;
$user_rank = "Ancient III";
$user_mmr = 6340;
$avatarLetter = $username ? strtoupper(substr($username, 0, 1)) : '?';
?>

<html lang="<?= $current_language === 'ru' ? 'ru' : 'en' ?>">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>MOBA Hub • Cyber Dota 2</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0a0a0f;
            font-family: 'Inter', 'Orbitron', sans-serif;
            padding-top: 85px;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 244, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 244, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: 0;
        }

        :root {
            --neon-cyan: #00f4ff;
            --neon-pink: #ff2a6d;
            --neon-purple: #c084fc;
            --neon-yellow: #ffd700;
            --cyber-glow: 0 0 10px rgba(0,244,255,0.5), 0 0 20px rgba(0,244,255,0.3);
            --gradient-cyber: linear-gradient(135deg, #00f4ff, #c084fc, #ff2a6d);
            --glass-cyber: rgba(10, 10, 20, 0.8);
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a0f; }
        ::-webkit-scrollbar-thumb { background: var(--neon-cyan); border-radius: 10px; }

        /* ШАПКА */
        .top-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(5, 5, 15, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--neon-cyan);
            box-shadow: 0 0 30px rgba(0,244,255,0.2);
            z-index: 10000;
            padding: 16px 40px;
            transition: all 0.3s ease;
        }

        .top-header.scrolled { padding: 10px 40px; }

        .header-inner {
            max-width: 1580px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 2rem;
            font-weight: 900;
            font-family: 'Orbitron', monospace;
            background: var(--gradient-cyber);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: pointer;
            position: relative;
        }
        
        .logo::before { content: '<>'; position: absolute; left: -30px; top: 50%; transform: translateY(-50%); font-size: 1rem; color: var(--neon-cyan); opacity: 0.5; }
        .logo::after { content: '/>'; position: absolute; right: -35px; top: 50%; transform: translateY(-50%); font-size: 1rem; color: var(--neon-pink); opacity: 0.5; }

        .nav-links { display: flex; gap: 12px; flex-wrap: wrap; }
        .nav-links a {
            color: #a0a0c0;
            font-weight: 600;
            padding: 10px 22px;
            text-decoration: none;
            transition: all 0.3s;
            border-radius: 40px;
            font-family: 'Orbitron', monospace;
            font-size: 0.9rem;
        }
        .nav-links a:hover { color: white; text-shadow: 0 0 10px var(--neon-cyan); background: rgba(0,244,255,0.1); }
        .nav-links a.active {
            color: white;
            background: linear-gradient(135deg, rgba(0,244,255,0.15), rgba(255,42,109,0.15));
            border: 1px solid var(--neon-cyan);
            box-shadow: 0 0 30px rgba(0,244,255,0.3);
        }

        /* Профиль */
        .user-section { position: relative; }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(0, 244, 255, 0.08);
            padding: 6px 20px 6px 10px;
            border-radius: 60px;
            border: 1px solid var(--neon-cyan);
            cursor: pointer;
            transition: all 0.3s;
        }
        .user-profile:hover { background: rgba(0, 244, 255, 0.15); transform: translateY(-2px); box-shadow: 0 0 30px rgba(0,244,255,0.3); }
   .user-avatar {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #00f4ff, #c084fc, #ff2a6d);
    position: relative;
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-avatar span {
    font-size: 1.4rem;
    font-weight: bold;
    color: #fff;
    font-family: 'Orbitron', monospace;
}
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 280px;
            background: rgba(5, 5, 15, 0.98);
            backdrop-filter: blur(20px);
            border: 1px solid var(--neon-cyan);
            border-radius: 20px;
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(0.95);
            transition: all 0.3s;
            z-index: 10001;
        }
        .dropdown-menu.show { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
        .dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: #ccc;
            text-decoration: none;
            transition: all 0.2s;
        }
        .dropdown-menu a i { width: 24px; color: var(--neon-cyan); }
        .dropdown-menu a:hover { background: rgba(0,244,255,0.1); color: white; }

        .auth-buttons { display: flex; gap: 12px; }
        .btn-login, .btn-register {
            padding: 10px 28px;
            border-radius: 40px;
            font-weight: 700;
            transition: all 0.3s;
            text-decoration: none;
            font-family: 'Orbitron', monospace;
        }
        .btn-login { border: 2px solid var(--neon-cyan); color: var(--neon-cyan); background: transparent; }
        .btn-login:hover { background: var(--neon-cyan); color: #0a0a1a; box-shadow: 0 0 30px var(--neon-cyan); }
        .btn-register { background: var(--gradient-cyber); color: white; }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 0 30px var(--neon-pink); }

        /* БАННЕР */
        .hero-banner {
            min-height: 500px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            margin: 20px 40px 40px;
            border-radius: 40px;
            border: 1px solid rgba(0,244,255,0.3);
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1617791160505-6f00504e3519?auto=format&fit=crop&q=85&w=2000') center/cover no-repeat;
            filter: brightness(0.25);
            transition: transform 10s ease;
        }
        .hero-banner:hover .hero-bg { transform: scale(1.1); }
        .hero-content { position: relative; z-index: 2; padding: 80px 2rem; }
        .hero-title {
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 900;
            font-family: 'Orbitron', monospace;
            background: var(--gradient-cyber);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: cyberPulse 2s ease-in-out infinite;
            margin-bottom: 20px;
        }
        @keyframes cyberPulse { 0%, 100% { filter: drop-shadow(0 0 20px rgba(0,244,255,0.5)); } 50% { filter: drop-shadow(0 0 50px rgba(0,244,255,0.8)); } }
        .hero-subtitle { font-size: 1.2rem; color: #c0c0e0; }
        .hero-stats { display: flex; justify-content: center; gap: 50px; margin-top: 60px; flex-wrap: wrap; }
        .hero-stat-value { font-size: 2.5rem; font-weight: 800; color: var(--neon-cyan); font-family: 'Orbitron', monospace; text-shadow: 0 0 20px var(--neon-cyan); }
        .hero-stat-label { font-size: 0.8rem; color: #a0a0c0; text-transform: uppercase; letter-spacing: 2px; }

        .container { max-width: 1400px; margin: 0 auto; padding: 0 30px 60px; position: relative; z-index: 1; }
        .content-section { display: none; animation: fadeIn 0.5s ease; }
        .content-section.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* ГЛАВНАЯ */
        .welcome-card {
            background: var(--glass-cyber);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 60px;
            text-align: center;
            border: 1px solid rgba(0,244,255,0.3);
            margin-bottom: 40px;
        }
        .welcome-title {
            font-size: 2.8rem;
            background: var(--gradient-cyber);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Orbitron', monospace;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }
        .stat-card {
            background: rgba(0, 244, 255, 0.03);
            border-radius: 20px;
            padding: 35px 20px;
            text-align: center;
            transition: all 0.3s;
            border: 1px solid rgba(0,244,255,0.15);
        }
        .stat-card:hover { transform: translateY(-8px); border-color: var(--neon-cyan); box-shadow: 0 0 30px rgba(0,244,255,0.2); }
        .stat-card i { font-size: 3rem; color: var(--neon-cyan); margin-bottom: 15px; }
        .stat-number { font-size: 2.2rem; font-weight: 800; color: white; font-family: 'Orbitron', monospace; }

        .meta-pulse {
            background: linear-gradient(135deg, rgba(0,244,255,0.05), rgba(192,132,252,0.05));
            border-radius: 30px;
            padding: 40px;
            margin-bottom: 40px;
            border: 1px solid rgba(0,244,255,0.2);
        }
        .meta-title { text-align: center; font-size: 1.8rem; color: var(--neon-cyan); margin-bottom: 30px; font-family: 'Orbitron', monospace; }
        .pulse-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; }
        .pulse-card {
            background: rgba(0,0,0,0.4);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            border: 1px solid rgba(0,244,255,0.15);
        }
        .pulse-card:hover { transform: translateY(-5px); border-color: var(--neon-cyan); }
        .pulse-hero-img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 2px solid var(--neon-cyan); }
        .pulse-name { font-size: 1.3rem; font-weight: 700; color: white; margin-bottom: 10px; }
        .pulse-stats { display: flex; justify-content: center; gap: 15px; margin-top: 10px; }
        .pulse-win { color: #4ade80; font-weight: 700; }
        .pulse-pick { color: var(--neon-cyan); }
        .pulse-change.up { color: #4ade80; }

        /* ========== СБОРКИ - ПИЗДАТАЯ ВЕРСИЯ ========== */
        .builds-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .builds-title {
            font-size: 2rem;
            font-family: 'Orbitron', monospace;
            background: var(--gradient-cyber);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            padding: 0 20px;
        }
        .builds-subtitle {
            color: #a0a0c0;
            margin-top: 10px;
        }
        .builds-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
        }
        .build-card {
            background: var(--glass-cyber);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s;
            border: 1px solid rgba(0,244,255,0.2);
        }
        .build-card:hover {
            transform: translateY(-10px);
            border-color: var(--neon-cyan);
            box-shadow: 0 0 40px rgba(0,244,255,0.3);
        }
        .build-header {
            background: linear-gradient(135deg, rgba(0,244,255,0.15), rgba(255,42,109,0.15));
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .build-hero-img {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--neon-cyan);
            box-shadow: 0 0 20px rgba(0,244,255,0.4);
        }
        .build-hero-name {
            font-size: 1.6rem;
            font-weight: 800;
            color: white;
            font-family: 'Orbitron', monospace;
        }
        .build-player {
            color: var(--neon-cyan);
            font-size: 0.85rem;
            margin-top: 5px;
        }
        .build-player i { margin-right: 5px; }
        .role-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-top: 10px;
            font-family: 'Orbitron', monospace;
        }
        .role-carry { background: rgba(255,70,70,0.3); color: #ff6b6b; border: 1px solid #ff6b6b; }
        .role-mid { background: rgba(157,78,221,0.3); color: #c084fc; border: 1px solid #c084fc; }
        .role-offlane { background: rgba(0,244,255,0.3); color: #00f4ff; border: 1px solid #00f4ff; }
        .role-support { background: rgba(74,222,128,0.3); color: #4ade80; border: 1px solid #4ade80; }
        .build-items { padding: 25px; }
        .items-label { color: #b0b0d0; margin-bottom: 15px; font-size: 0.8rem; letter-spacing: 1px; }
        .items-grid {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .items-grid img {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: rgba(0,0,0,0.5);
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid rgba(0,244,255,0.3);
        }
        .items-grid img:hover {
            transform: scale(1.15) translateY(-5px);
            box-shadow: 0 0 20px rgba(0,244,255,0.5);
            border-color: var(--neon-cyan);
        }
        .build-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(0,244,255,0.2);
        }
        .build-stat {
            text-align: center;
            flex: 1;
        }
        .build-stat-value {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--neon-yellow);
            font-family: 'Orbitron', monospace;
        }
        .build-stat-label {
            font-size: 0.65rem;
            color: #a0a0c0;
        }
        .copy-build {
            margin-top: 15px;
            text-align: center;
        }
        .copy-btn {
            background: rgba(0,244,255,0.1);
            border: 1px solid var(--neon-cyan);
            color: var(--neon-cyan);
            padding: 8px 20px;
            border-radius: 30px;
            font-family: 'Orbitron', monospace;
            font-size: 0.7rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        .copy-btn:hover {
            background: var(--neon-cyan);
            color: #0a0a0f;
            box-shadow: 0 0 15px var(--neon-cyan);
        }

        /* ========== ГАЙДЫ - ПИЗДАТАЯ ВЕРСИЯ ========== */
        .guides-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .guides-title {
            font-size: 2rem;
            font-family: 'Orbitron', monospace;
            background: var(--gradient-cyber);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .guides-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        .guide-card {
            background: var(--glass-cyber);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 35px;
            transition: all 0.4s;
            border: 1px solid rgba(0,244,255,0.15);
            position: relative;
            overflow: hidden;
        }
        .guide-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0,244,255,0.05), transparent);
            transition: left 0.5s;
        }
        .guide-card:hover::before { left: 100%; }
        .guide-card:hover {
            transform: translateY(-8px);
            border-color: var(--neon-cyan);
            box-shadow: 0 0 40px rgba(0,244,255,0.2);
        }
        .guide-icon {
            font-size: 3rem;
            background: var(--gradient-cyber);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        .guide-level {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-bottom: 15px;
            font-family: 'Orbitron', monospace;
        }
        .guide-beginner { background: rgba(74,222,128,0.2); color: #4ade80; border: 1px solid #4ade80; }
        .guide-intermediate { background: rgba(250,204,21,0.2); color: #facc15; border: 1px solid #facc15; }
        .guide-advanced { background: rgba(248,113,113,0.2); color: #f87171; border: 1px solid #f87171; }
        .guide-title {
            font-size: 1.4rem;
            color: white;
            margin-bottom: 20px;
            font-family: 'Orbitron', monospace;
        }
        .guide-list {
            list-style: none;
            text-align: left;
        }
        .guide-list li {
            padding: 10px 0;
            color: #b0b0d0;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px dashed rgba(0,244,255,0.1);
        }
        .guide-list li:last-child { border-bottom: none; }
        .guide-list li i {
            color: var(--neon-cyan);
            width: 20px;
        }
        .guide-footer {
            margin-top: 20px;
            padding-top: 15px;
            text-align: center;
            border-top: 1px solid rgba(0,244,255,0.2);
        }
        .guide-btn {
            background: linear-gradient(135deg, rgba(0,244,255,0.15), rgba(255,42,109,0.15));
            border: 1px solid var(--neon-cyan);
            color: var(--neon-cyan);
            padding: 10px 25px;
            border-radius: 30px;
            font-family: 'Orbitron', monospace;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        .guide-btn:hover {
            background: var(--gradient-cyber);
            color: white;
            transform: translateY(-2px);
        }

        /* ========== НОВОСТИ - ПИЗДАТАЯ ВЕРСИЯ ========== */
        .news-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .news-title-main {
            font-size: 2rem;
            font-family: 'Orbitron', monospace;
            background: var(--gradient-cyber);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
        }
        .news-card {
            background: var(--glass-cyber);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s;
            border: 1px solid rgba(255,42,109,0.2);
        }
        .news-card:hover {
            transform: translateY(-10px);
            border-color: var(--neon-pink);
            box-shadow: 0 0 40px rgba(255,42,109,0.3);
        }
        .news-img {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .news-tag {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--neon-pink);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            font-family: 'Orbitron', monospace;
            box-shadow: 0 0 15px rgba(255,42,109,0.5);
        }
        .news-date {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: rgba(0,0,0,0.7);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            color: var(--neon-cyan);
            font-family: 'Orbitron', monospace;
        }
        .news-body { padding: 25px; }
        .news-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 15px;
            font-family: 'Orbitron', monospace;
        }
        .news-text {
            color: #b0b0d0;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .news-readmore {
            color: var(--neon-cyan);
            text-decoration: none;
            font-family: 'Orbitron', monospace;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .news-readmore:hover {
            gap: 12px;
            text-shadow: 0 0 10px var(--neon-cyan);
        }

        /* ГЕРОИ */
        .heroes-container { max-width: 1400px; margin: 0 auto; }
        .heroes-header-modern {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px 25px;
            background: rgba(0, 244, 255, 0.05);
            border-radius: 20px;
            border: 1px solid rgba(0, 244, 255, 0.2);
        }
        .heroes-title-block { display: flex; align-items: center; gap: 15px; }
        .heroes-icon { font-size: 2.5rem; animation: iconPulse 2s ease infinite; }
        @keyframes iconPulse { 0%, 100% { transform: scale(1); text-shadow: 0 0 10px #00f4ff; } 50% { transform: scale(1.1); text-shadow: 0 0 30px #00f4ff; } }
        .heroes-title-modern {
            font-size: 1.8rem;
            font-family: 'Orbitron', monospace;
            background: linear-gradient(135deg, #00f4ff, #c084fc, #ff2a6d);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .heroes-count { background: rgba(0, 244, 255, 0.2); padding: 5px 15px; border-radius: 30px; font-family: 'Orbitron', monospace; font-weight: bold; color: #00f4ff; border: 1px solid rgba(0, 244, 255, 0.5); }
        .cyber-btn {
            background: linear-gradient(135deg, rgba(0,244,255,0.15), rgba(255,42,109,0.15));
            border: 1px solid #00f4ff;
            color: #00f4ff;
            padding: 12px 25px;
            border-radius: 40px;
            font-family: 'Orbitron', monospace;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cyber-btn:hover { background: linear-gradient(135deg, #00f4ff, #ff2a6d); color: white; transform: translateY(-3px); box-shadow: 0 0 30px rgba(0,244,255,0.5); }
        .filters-panel { background: rgba(10, 10, 20, 0.8); backdrop-filter: blur(10px); border-radius: 20px; padding: 25px; margin-bottom: 30px; border: 1px solid rgba(0, 244, 255, 0.2); }
        .filter-group { margin-bottom: 20px; }
        .filter-group:last-child { margin-bottom: 0; }
        .filter-label { color: #00f4ff; font-family: 'Orbitron', monospace; font-size: 0.75rem; letter-spacing: 2px; margin-bottom: 12px; }
        .attr-filters, .difficulty-filters, .sort-filters { display: flex; flex-wrap: wrap; gap: 10px; }
        .filter-btn, .diff-btn, .sort-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 244, 255, 0.3);
            color: #b0b0d0;
            padding: 8px 18px;
            border-radius: 30px;
            font-family: 'Orbitron', monospace;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        .filter-btn:hover, .diff-btn:hover, .sort-btn:hover { border-color: #00f4ff; color: white; transform: translateY(-2px); }
        .filter-btn.active, .diff-btn.active, .sort-btn.active { background: linear-gradient(135deg, #00f4ff, #c084fc); border-color: #00f4ff; color: white; box-shadow: 0 0 20px rgba(0,244,255,0.4); }
        .search-bar-modern { position: relative; margin-bottom: 35px; }
        .search-icon-modern { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #00f4ff; font-size: 1.2rem; }
        #heroSearchModern {
            width: 100%;
            padding: 16px 50px 16px 55px;
            background: rgba(10, 10, 20, 0.8);
            border: 2px solid rgba(0, 244, 255, 0.3);
            border-radius: 60px;
            color: white;
            font-size: 1rem;
            font-family: 'Orbitron', monospace;
        }
        #heroSearchModern:focus { outline: none; border-color: #00f4ff; box-shadow: 0 0 30px rgba(0,244,255,0.3); }
        .clear-search { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.1); border: none; color: #b0b0d0; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; }
        .clear-search:hover { background: #ff2a6d; color: white; }
        .heroes-grid-modern { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px; }
        .hero-card-modern {
            background: linear-gradient(135deg, rgba(15,15,30,0.95), rgba(10,10,20,0.95));
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s;
            border: 1px solid rgba(0,244,255,0.2);
            cursor: pointer;
        }
        .hero-card-modern:hover { transform: translateY(-10px); border-color: #00f4ff; box-shadow: 0 20px 50px rgba(0,244,255,0.3); }
        .hero-portrait-modern { height: 260px; background-size: cover; background-position: center; position: relative; }
        .hero-portrait-modern::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent 50%); }
        .hero-badge { position: absolute; top: 15px; right: 15px; z-index: 2; }
        .hero-attr-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
            font-family: 'Orbitron', monospace;
            backdrop-filter: blur(5px);
        }
        .hero-attr-badge.str { background: rgba(255,70,70,0.8); color: #ff6b6b; border: 1px solid #ff6b6b; }
        .hero-attr-badge.agi { background: rgba(74,222,128,0.8); color: #4ade80; border: 1px solid #4ade80; }
        .hero-attr-badge.int { background: rgba(0,244,255,0.8); color: #00f4ff; border: 1px solid #00f4ff; }
        .hero-attr-badge.all { background: rgba(192,132,252,0.8); color: #c084fc; border: 1px solid #c084fc; }
        .hero-diff-badge { position: absolute; bottom: 15px; right: 15px; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; color: #ffd700; font-family: 'Orbitron', monospace; }
        .hero-info-modern { padding: 20px; text-align: center; }
        .hero-name-modern { font-size: 1.5rem; font-weight: 800; font-family: 'Orbitron', monospace; background: linear-gradient(135deg, white, #c0c0ff); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 15px; }
        .hero-stats-modern { display: flex; justify-content: center; gap: 20px; margin-bottom: 15px; padding: 10px; background: rgba(0,244,255,0.05); border-radius: 15px; }
        .hero-stat-value { font-size: 1.1rem; font-weight: bold; color: #00f4ff; font-family: 'Orbitron', monospace; }
        .hero-stat-label { font-size: 0.65rem; color: #a0a0c0; text-transform: uppercase; }
        .hero-roles { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }
        .role-tag { background: rgba(0,244,255,0.1); padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; color: #00f4ff; font-family: 'Orbitron', monospace; }

        .loading-modern { text-align: center; padding: 80px; }
        .cyber-spinner { width: 60px; height: 60px; margin: 0 auto 20px; border: 3px solid rgba(0,244,255,0.2); border-top-color: #00f4ff; border-right-color: #c084fc; border-bottom-color: #ff2a6d; border-radius: 50%; animation: cyberSpin 1s linear infinite; }
        @keyframes cyberSpin { to { transform: rotate(360deg); } }
        .no-results { text-align: center; padding: 60px; background: rgba(0,244,255,0.05); border-radius: 30px; border: 1px dashed rgba(0,244,255,0.3); }
        .hero-highlight { animation: heroFlash 0.6s ease 3; box-shadow: 0 0 50px rgba(0,244,255,0.8); }
        @keyframes heroFlash { 0%, 100% { transform: scale(1); border-color: #00f4ff; } 50% { transform: scale(1.05); border-color: #ff2a6d; } }

        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            background: rgba(0,244,255,0.15);
            border: 2px solid var(--neon-cyan);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 999;
        }
        .scroll-top.visible { opacity: 1; visibility: visible; }
        .scroll-top:hover { background: var(--neon-cyan); transform: translateY(-5px); }
        .scroll-top i { color: white; font-size: 1.3rem; }

        .cyber-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; overflow: hidden; }
        .cyber-bg span { position: absolute; width: 2px; height: 2px; background: var(--neon-cyan); opacity: 0.5; animation: float 20s infinite linear; }
        @keyframes float { 0% { transform: translateY(100vh) rotate(0deg); opacity: 0; } 10% { opacity: 0.5; } 90% { opacity: 0.5; } 100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; } }

        @media (max-width: 1200px) {
            .heroes-grid-modern {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 900px) {
            .top-header { padding: 12px 20px; }
            .hero-banner { margin: 20px 20px 30px; }
            .container { padding: 0 20px 40px; }
            .builds-grid, .guides-grid, .news-grid, .heroes-grid-modern { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .heroes-grid-modern {
                grid-template-columns: 1fr;
            }
            .nav-links { order: 3; width: 100%; justify-content: center; margin-top: 10px; }
            .welcome-card { padding: 30px 20px; }
            .welcome-title { font-size: 1.8rem; }
        }
                /* ========== КИБЕРПАНК ГЛАВНАЯ (СПОКОЙНАЯ ВЕРСИЯ) ========== */
        .cyber-welcome {
            position: relative;
            background: linear-gradient(135deg, #0a0a1a 0%, #1a0a2e 50%, #0a0a1a 100%);
            border-radius: 40px;
            padding: 80px 40px;
            margin-bottom: 60px;
            overflow: hidden;
            border: 1px solid rgba(0, 244, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .matrix-rain {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            opacity: 0.05;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .glitch-wrapper {
            margin-bottom: 20px;
        }

        .glitch-text {
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 900;
            font-family: 'Orbitron', monospace;
            position: relative;
            background: linear-gradient(135deg, #00b8c4, #a070d0, #e02060);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: none;
        }

        .glitch-text::before,
        .glitch-text::after {
            display: none;
        }

        .cyber-tagline {
            color: #a070d0;
            font-family: 'Orbitron', monospace;
            letter-spacing: 4px;
            font-size: 0.9rem;
            margin-bottom: 30px;
            animation: none;
        }

        .neon-border {
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00b8c4, #a070d0, #e02060, transparent);
            margin: 20px auto;
        }

        .stats-cyber {
            display: flex;
            justify-content: center;
            gap: 60px;
            margin: 40px 0;
            flex-wrap: wrap;
        }

        .stat-cyber-item {
            text-align: center;
        }

        .stat-cyber-number {
            font-size: 2.5rem;
            font-weight: 800;
            font-family: 'Orbitron', monospace;
            color: #ffd700;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
        }

        .stat-cyber-label {
            font-size: 0.8rem;
            color: #a0a0c0;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .cyber-cta {
            background: linear-gradient(135deg, #00b8c4, #a070d0);
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-family: 'Orbitron', monospace;
            font-weight: bold;
            color: #0a0a1a;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 15px;
            font-size: 1.1rem;
        }

        .cyber-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px rgba(0, 184, 196, 0.4);
            gap: 20px;
        }

        .section-title-cyber {
            text-align: center;
            margin: 50px 0 30px;
            position: relative;
        }

        .section-title-cyber i {
            font-size: 2rem;
            color: #00b8c4;
            margin-right: 15px;
            animation: none;
        }

        .section-title-cyber h2 {
            font-size: 1.8rem;
            font-family: 'Orbitron', monospace;
            background: linear-gradient(135deg, #00b8c4, #a070d0, #e02060);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .title-line {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #00b8c4, #e02060);
            margin: 15px auto 0;
            border-radius: 3px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .meta-card {
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }

        .meta-card:hover {
            transform: translateY(-5px);
        }

        .meta-card-glow {
            position: absolute;
            inset: -2px;
            background: linear-gradient(45deg, #00b8c4, #a070d0, #e02060);
            border-radius: 30px;
            opacity: 0;
            transition: opacity 0.3s;
            filter: blur(8px);
        }

        .meta-card:hover .meta-card-glow {
            opacity: 0.3;
        }

        .meta-card-inner {
            position: relative;
            background: rgba(10, 10, 20, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 30px;
            text-align: center;
            border: 1px solid rgba(0, 184, 196, 0.3);
            transition: all 0.3s;
        }

        .meta-rank {
            position: absolute;
            top: -15px;
            left: 20px;
            background: linear-gradient(135deg, #ffd700, #ff8c00);
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-family: 'Orbitron', monospace;
            color: #0a0a1a;
            font-size: 0.9rem;
        }

        .meta-hero-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 20px 0;
            border: 2px solid #00b8c4;
            box-shadow: 0 0 15px rgba(0, 184, 196, 0.2);
            transition: all 0.3s;
        }

        .meta-card:hover .meta-hero-img {
            transform: scale(1.05);
            border-color: #ffd700;
        }

        .meta-hero-name {
            font-size: 1.5rem;
            font-weight: bold;
            font-family: 'Orbitron', monospace;
            color: white;
            margin-bottom: 15px;
        }

        .meta-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 15px;
        }

        .meta-win, .meta-pick {
            font-size: 0.8rem;
            padding: 4px 12px;
            border-radius: 20px;
        }

        .meta-win {
            background: rgba(74, 222, 128, 0.15);
            color: #4ade80;
        }

        .meta-pick {
            background: rgba(0, 184, 196, 0.15);
            color: #00b8c4;
        }

        .meta-bar {
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            overflow: hidden;
            margin: 15px 0;
        }

        .meta-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #00b8c4, #a070d0);
            border-radius: 2px;
        }

        .meta-trend {
            font-size: 0.7rem;
            padding: 3px 10px;
            border-radius: 15px;
            display: inline-block;
        }

        .meta-trend.up {
            background: rgba(74, 222, 128, 0.15);
            color: #4ade80;
        }

        .meta-trend.down {
            background: rgba(248, 113, 113, 0.15);
            color: #f87171;
        }

        .news-meta-grid {
            display: grid;
            gap: 12px;
            margin-bottom: 40px;
        }

        .news-meta-card {
            background: rgba(10, 10, 20, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 18px;
            display: flex;
            gap: 18px;
            align-items: center;
            border: 1px solid rgba(0, 184, 196, 0.15);
            transition: all 0.3s;
            cursor: pointer;
        }

        .news-meta-card:hover {
            transform: translateX(8px);
            border-color: #00b8c4;
            background: rgba(0, 184, 196, 0.05);
        }

        .news-meta-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, rgba(0, 184, 196, 0.15), rgba(160, 112, 208, 0.15));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .news-meta-icon i {
            background: linear-gradient(135deg, #00b8c4, #e02060);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .news-meta-content {
            flex: 1;
        }

        .news-meta-title {
            font-weight: bold;
            color: white;
            margin-bottom: 4px;
            font-family: 'Orbitron', monospace;
            font-size: 0.85rem;
        }

        .news-meta-text {
            font-size: 0.75rem;
            color: #a0a0c0;
            margin-bottom: 4px;
        }

        .news-meta-time {
            font-size: 0.65rem;
            color: #00b8c4;
        }

        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
            margin-bottom: 40px;
        }

        .achievement-card {
            background: linear-gradient(135deg, rgba(0, 184, 196, 0.05), rgba(160, 112, 208, 0.05));
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            border: 1px solid rgba(0, 184, 196, 0.15);
        }

        .achievement-card:hover {
            transform: translateY(-3px);
            border-color: #00b8c4;
            background: rgba(0, 184, 196, 0.08);
        }

        .achievement-icon {
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .achievement-icon i {
            background: linear-gradient(135deg, #ffd700, #ff8c00);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .achievement-stat {
            font-size: 1.6rem;
            font-weight: 800;
            font-family: 'Orbitron', monospace;
            color: #ffd700;
            margin-bottom: 4px;
        }

        .achievement-label {
            font-size: 0.7rem;
            color: #a0a0c0;
            letter-spacing: 1px;
        }
                /* ========== ГАЙДЫ - УЛЬТРА ПИЗДАТАЯ ВЕРСИЯ ========== */
        .guides-header {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }
        
        .guides-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            height: 100px;
            background: radial-gradient(circle, rgba(0,184,196,0.15), transparent);
            filter: blur(30px);
            pointer-events: none;
        }
        
        .guides-title-ultra {
            font-size: 2.5rem;
            font-family: 'Orbitron', monospace;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            margin-bottom: 15px;
        }
        
        .guides-title-ultra i {
            font-size: 2rem;
            background: linear-gradient(135deg, #00b8c4, #e02060);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .title-text {
            background: linear-gradient(135deg, #00b8c4, #a070d0, #e02060);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 4px;
        }
        
        .guides-subtitle-ultra {
            color: #a0a0c0;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .subtitle-line {
            color: #e02060;
            font-size: 0.8rem;
        }
        
        .guides-grid-ultra {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 35px;
            margin-top: 20px;
        }
        
        .guide-card-ultra {
            position: relative;
            background: linear-gradient(135deg, rgba(15,15,30,0.95), rgba(8,8,20,0.98));
            border-radius: 28px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid rgba(0,184,196,0.2);
        }
        
        .guide-card-ultra:hover {
            transform: translateY(-12px);
            border-color: rgba(0,184,196,0.5);
        }
        
        .card-border-glow {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #00b8c4, #a070d0, #e02060);
            opacity: 0;
            transition: opacity 0.4s;
            z-index: -1;
            border-radius: 28px;
            filter: blur(12px);
        }
        
        .guide-card-ultra:hover .card-border-glow {
            opacity: 0.3;
        }
        
        .card-header {
            padding: 30px 30px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 1px solid rgba(0,184,196,0.1);
        }
        
        .card-icon-wrapper {
            position: relative;
        }
        
        .card-icon-bg {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(0,184,196,0.15), rgba(224,32,96,0.15));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            border: 1px solid rgba(0,184,196,0.3);
        }
        
        .guide-card-ultra:hover .card-icon-bg {
            transform: scale(1.05) rotate(5deg);
            border-color: #00b8c4;
        }
        
        .card-icon-bg i {
            font-size: 2.2rem;
            background: linear-gradient(135deg, #00b8c4, #e02060);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .card-level-badge {
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 700;
            font-family: 'Orbitron', monospace;
            letter-spacing: 1px;
        }
        
        .beginner-badge {
            background: linear-gradient(135deg, rgba(74,222,128,0.15), rgba(74,222,128,0.05));
            color: #4ade80;
            border: 1px solid rgba(74,222,128,0.4);
        }
        
        .intermediate-badge {
            background: linear-gradient(135deg, rgba(0,184,196,0.15), rgba(0,184,196,0.05));
            color: #00b8c4;
            border: 1px solid rgba(0,184,196,0.4);
        }
        
        .advanced-badge {
            background: linear-gradient(135deg, rgba(224,32,96,0.15), rgba(224,32,96,0.05));
            color: #e02060;
            border: 1px solid rgba(224,32,96,0.4);
        }
        
        .card-content {
            padding: 25px 30px;
        }
        
        .card-title {
            font-size: 1.4rem;
            font-family: 'Orbitron', monospace;
            color: white;
            margin-bottom: 15px;
        }
        
        .card-divider {
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #00b8c4, #e02060);
            margin-bottom: 20px;
            border-radius: 3px;
        }
        
        .guide-list-ultra {
            list-style: none;
        }
        
        .guide-list-ultra li {
            padding: 12px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #b0b0d0;
            font-size: 0.9rem;
            border-bottom: 1px dashed rgba(255,255,255,0.05);
            transition: all 0.2s;
        }
        
        .guide-list-ultra li:hover {
            transform: translateX(5px);
            color: white;
        }
        
        .guide-list-ultra li i {
            color: #00b8c4;
            font-size: 0.9rem;
            width: 20px;
        }
        
        .card-footer {
            padding: 0 30px 25px;
        }
        
        .guide-btn-ultra {
            width: 100%;
            padding: 14px;
            border-radius: 50px;
            font-family: 'Orbitron', monospace;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: none;
        }
        
        .beginner-btn {
            background: linear-gradient(135deg, rgba(74,222,128,0.2), rgba(74,222,128,0.05));
            color: #4ade80;
            border: 1px solid rgba(74,222,128,0.4);
        }
        
        .beginner-btn:hover {
            background: linear-gradient(135deg, #4ade80, #22c55e);
            color: #0a0a1a;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(74,222,128,0.4);
        }
        
        .intermediate-btn {
            background: linear-gradient(135deg, rgba(0,184,196,0.2), rgba(0,184,196,0.05));
            color: #00b8c4;
            border: 1px solid rgba(0,184,196,0.4);
        }
        
        .intermediate-btn:hover {
            background: linear-gradient(135deg, #00b8c4, #0099a3);
            color: #0a0a1a;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,184,196,0.4);
        }
        
        .advanced-btn {
            background: linear-gradient(135deg, rgba(224,32,96,0.2), rgba(224,32,96,0.05));
            color: #e02060;
            border: 1px solid rgba(224,32,96,0.4);
        }
        
        .advanced-btn:hover {
            background: linear-gradient(135deg, #e02060, #c01050);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(224,32,96,0.4);
        }
        
        .guide-btn-ultra span {
            letter-spacing: 1px;
        }
        
        .card-stats {
            display: flex;
            justify-content: space-around;
            padding: 15px 30px;
            background: rgba(0,0,0,0.3);
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        
        .card-stats .stat {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.75rem;
            color: #a0a0c0;
        }
        
        .card-stats .stat i {
            color: #ffd700;
            font-size: 0.8rem;
        }
        
        @media (max-width: 900px) {
            .guides-grid-ultra {
                grid-template-columns: 1fr;
            }
            .guides-title-ultra {
                font-size: 1.8rem;
                gap: 15px;
            }
        }
                /* ========== НОВОСТИ  ========== */
        .news-header-ultra {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            padding: 20px 0;
        }
        
        .news-header-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            height: 120px;
            background: radial-gradient(circle, rgba(224,32,96,0.15), transparent);
            filter: blur(40px);
            pointer-events: none;
        }
        
        .news-header-badge {
            display: inline-block;
            padding: 6px 20px;
            background: linear-gradient(135deg, rgba(224,32,96,0.2), rgba(0,184,196,0.1));
            border-radius: 30px;
            font-size: 0.7rem;
            font-family: 'Orbitron', monospace;
            color: #e02060;
            letter-spacing: 2px;
            margin-bottom: 15px;
            border: 1px solid rgba(224,32,96,0.3);
        }
        
        .news-title-ultra {
            font-size: 2.5rem;
            font-family: 'Orbitron', monospace;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        .title-border {
            color: #e02060;
            font-size: 1.8rem;
            opacity: 0.7;
        }
        
        .news-title-ultra span:first-child,
        .news-title-ultra span:last-child {
            background: linear-gradient(135deg, #e02060, #00b8c4);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .news-subtitle-ultra {
            color: #a0a0c0;
            font-size: 0.8rem;
            letter-spacing: 3px;
        }
        
        .news-header-line {
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, #e02060, #00b8c4);
            margin: 20px auto 0;
            border-radius: 2px;
        }
        
        .news-grid-ultra {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 35px;
            margin-bottom: 50px;
        }
        
        .news-card-ultra {
            position: relative;
            background: linear-gradient(135deg, rgba(12,12,25,0.95), rgba(8,8,20,0.98));
            border-radius: 28px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid rgba(224,32,96,0.2);
        }
        
        .news-card-ultra:hover {
            transform: translateY(-10px);
            border-color: rgba(224,32,96,0.5);
        }
        
        .news-card-glow {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #e02060, #00b8c4);
            opacity: 0;
            transition: opacity 0.4s;
            z-index: -1;
            border-radius: 28px;
            filter: blur(15px);
        }
        
        .news-card-ultra:hover .news-card-glow {
            opacity: 0.2;
        }
        
        .news-image-wrapper {
            position: relative;
            overflow: hidden;
        }
        
        .news-image {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
            transition: transform 0.5s;
        }
        
        .news-card-ultra:hover .news-image {
            transform: scale(1.05);
        }
        
        .news-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0.8) 100%);
        }
        
        .news-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, #e02060, #c01050);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            font-family: 'Orbitron', monospace;
            color: white;
            z-index: 2;
        }
        
        .news-category.cyan {
            background: linear-gradient(135deg, #00b8c4, #0099a3);
        }
        
        .news-category.pink {
            background: linear-gradient(135deg, #e02060, #c01050);
        }
        
        .news-date-ultra {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(5px);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-family: 'Orbitron', monospace;
            color: #00b8c4;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 2;
        }
        
        .news-content-ultra {
            padding: 25px;
            position: relative;
        }
        
        .news-icon-badge {
            position: absolute;
            top: -25px;
            right: 25px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #e02060, #c01050);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            box-shadow: 0 5px 15px rgba(224,32,96,0.3);
        }
        
        .news-icon-badge.cyan-bg {
            background: linear-gradient(135deg, #00b8c4, #0099a3);
        }
        
        .news-icon-badge.pink-bg {
            background: linear-gradient(135deg, #e02060, #c01050);
        }
        
        .news-title-ultra {
            font-size: 1.3rem;
            font-weight: 800;
            font-family: 'Orbitron', monospace;
            color: white;
            margin-bottom: 12px;
            padding-right: 50px;
        }
        
        .news-divider {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, #e02060, transparent);
            margin-bottom: 15px;
        }
        
        .news-text-ultra {
            color: #b0b0d0;
            line-height: 1.6;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        
        .news-footer-ultra {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        
        .news-stats {
            display: flex;
            gap: 15px;
        }
        
        .news-stats span {
            font-size: 0.7rem;
            color: #a0a0c0;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .news-stats span i {
            color: #ffd700;
            font-size: 0.7rem;
        }
        
        .news-readmore-ultra {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-family: 'Orbitron', monospace;
            font-size: 0.75rem;
            color: #e02060;
            transition: all 0.3s;
        }
        
        .news-readmore-ultra:hover {
            gap: 15px;
            color: #00b8c4;
        }
        
        /* Быстрые новости */
        .quick-news {
            background: linear-gradient(135deg, rgba(0,184,196,0.05), rgba(224,32,96,0.05));
            border-radius: 28px;
            padding: 25px;
            border: 1px solid rgba(224,32,96,0.2);
        }
        
        .quick-news-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
            font-family: 'Orbitron', monospace;
            font-size: 0.9rem;
            color: #00b8c4;
            letter-spacing: 2px;
        }
        
        .quick-news-header i {
            color: #e02060;
        }
        
        .quick-news-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .quick-news-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            background: rgba(0,0,0,0.3);
            border-radius: 15px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .quick-news-item:hover {
            transform: translateX(5px);
            background: rgba(0,184,196,0.1);
        }
        
        .quick-dot {
            width: 8px;
            height: 8px;
            background: #e02060;
            border-radius: 50%;
            animation: pulse-dot 2s infinite;
        }
        
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }
        
        .quick-text {
            flex: 1;
            font-size: 0.85rem;
            color: white;
        }
        
        .quick-time {
            font-size: 0.65rem;
            color: #a0a0c0;
            font-family: 'Orbitron', monospace;
        }
        
        @media (max-width: 900px) {
            .news-grid-ultra {
                grid-template-columns: 1fr;
            }
            .news-title-ultra {
                font-size: 1.8rem;
            }
            .title-border {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="cyber-bg" id="cyberBg"></div>
<script>
const bg = document.getElementById('cyberBg');
for (let i = 0; i < 100; i++) {
    const span = document.createElement('span');
    span.style.width = (Math.random() * 3 + 1) + 'px';
    span.style.height = span.style.width;
    span.style.left = Math.random() * 100 + '%';
    span.style.animationDelay = Math.random() * 20 + 's';
    span.style.animationDuration = Math.random() * 15 + 10 + 's';
    bg.appendChild(span);
}
</script>

<!-- ШАПКА -->
<header class="top-header" id="mainHeader">
    <div class="header-inner">
        <div class="logo" onclick="location.href='index.php'">MOBA<span style="color:#ff2a6d;">Hub</span></div>
<nav class="nav-links">
    <a class="nav-item active" data-page="home"><i class="fas fa-home"></i> <?= __('home') ?></a>
    <a class="nav-item" data-page="heroes"><i class="fas fa-users"></i> <?= __('heroes') ?></a>
    <a class="nav-item" data-page="builds"><i class="fas fa-tools"></i> <?= __('builds') ?></a>
    <a class="nav-item" data-page="guides"><i class="fas fa-book-open"></i> <?= __('guides') ?></a>
    <a class="nav-item" data-page="news"><i class="fas fa-newspaper"></i> <?= __('news') ?></a>
</nav>
                         <div class="user-section">
                            <?php if ($username): ?>
                                <div class="user-profile" id="profileBtn">
  <div class="user-avatar" id="headerAvatar">
    <img src="" alt="" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: none;">
    <span id="headerAvatarLetter"><?= htmlspecialchars($avatarLetter) ?></span>
    <div class="avatar-status online"></div>
</div>
                                    <div class="user-info">
                                        <div class="user-name"><?= htmlspecialchars($username) ?></div>
                                        <div class="user-rank">
                                            <i class="fas fa-trophy"></i>
                                            <span><?= htmlspecialchars($user_rank) ?></span>
                                            <span class="user-mmr"><?= $user_mmr ?> MMR</span>
                                        </div>
                                    </div>
                                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                                </div>
                                
                                <div class="dropdown-menu" id="dropdownMenu">
                                    <div class="dropdown-header">
                                        <div class="dropdown-avatar"><?= htmlspecialchars($avatarLetter) ?></div>
                                        <div class="dropdown-user-info">
                                            <div class="dropdown-username"><?= htmlspecialchars($username) ?></div>
                                            <div class="dropdown-rank"><?= htmlspecialchars($user_rank) ?></div>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider"></div>
<a href="profile.php" class="dropdown-item">
    <i class="fas fa-user-circle"></i>
    <span><?= __('my_profile') ?></span>
    <i class="fas fa-arrow-right item-arrow"></i>
</a>
<a href="statistics.php" class="dropdown-item">
    <i class="fas fa-chart-line"></i>
    <span><?= __('statistics') ?></span>
    <i class="fas fa-arrow-right item-arrow"></i>
</a>
<?php
// Проверяем, является ли пользователь админом
$is_admin = false;
if ($username) {
    try {
        $host = 'localhost';
        $dbname = 'moba_hub';
        $user = 'root';
        $pass = '';
        $pdo_check = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $stmt = $pdo_check->prepare("SELECT is_admin FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $is_admin = $stmt->fetchColumn();
    } catch(PDOException $e) {
        $is_admin = false;
    }
}
?>
<?php if ($is_admin): ?>
<a href="simple_admin.php" class="dropdown-item" style="border-left: 3px solid #ff2a6d;">
    <i class="fas fa-shield-alt" style="color: #ff2a6d !important;"></i>
    <span style="color: #ff2a6d !important;">АДМИНКА</span>
    <i class="fas fa-arrow-right item-arrow" style="color: #ff2a6d !important;"></i>
</a>
<?php endif; ?>
<a href="settings.php" class="dropdown-item">
    <i class="fas fa-cog"></i>
    <span><?= __('settings') ?></span>
    <i class="fas fa-arrow-right item-arrow"></i>
</a>
<a href="logout.php" class="dropdown-item logout-item">
    <i class="fas fa-sign-out-alt"></i>
    <span><?= __('logout') ?></span>
    <i class="fas fa-arrow-right item-arrow"></i>
</a>
                                </div>
                            <?php else: ?>
                                <div class="auth-buttons">
<a href="login-page.php" class="btn-login">
    <i class="fas fa-sign-in-alt"></i>
    <span><?= __('login') ?></span>
</a>
<a href="register-page.php" class="btn-register">
    <i class="fas fa-user-plus"></i>
    <span><?= __('register') ?></span>
</a>
                                </div>
                            <?php endif; ?>
                        </div>
    </div>
</header>

<!-- БАННЕР -->
<section class="hero-banner">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <h1 class="hero-title">MOBA HUB</h1>
        <p class="hero-subtitle">CYBER DOTA 2 HUB • ПАТЧ 7.41 • ИЮНЬ 2026</p>
        <div class="hero-stats">
<div class="hero-stat"><div class="hero-stat-value">124+</div><div class="hero-stat-label"><?= __('heroes') ?></div></div>
<div class="hero-stat"><div class="hero-stat-value">500+</div><div class="hero-stat-label"><?= __('builds') ?></div></div>
<div class="hero-stat"><div class="hero-stat-value">50K+</div><div class="hero-stat-label"><?= $current_language === 'ru' ? 'ИГРОКОВ' : 'PLAYERS' ?></div></div>
        </div>
    </div>
</section>

<!-- КОНТЕЙНЕР -->
<div class="container">
    
<!-- ГЛАВНАЯ - КИБЕРПАНК ВЕРСИЯ -->
<div id="home-page" class="content-section active">
    <!-- Приветственный баннер с эффектом матрицы -->
    <div class="cyber-welcome">
        <div class="matrix-rain" id="matrixRain"></div>
        <div class="welcome-content">
            <div class="glitch-wrapper">
                <h1 class="glitch-text" data-text="MOBA HUB">MOBA HUB</h1>
            </div>
            <p class="cyber-tagline">// ВОЙДИ В МИР КИБЕРСПОРТА</p>
            <div class="neon-border"></div>
            <div class="stats-cyber">
                <div class="stat-cyber-item">
                    <div class="stat-cyber-number" data-target="124">0</div>
                    <div class="stat-cyber-label">ГЕРОЕВ</div>
                </div>
                <div class="stat-cyber-item">
                    <div class="stat-cyber-number" data-target="500">0</div>
                    <div class="stat-cyber-label">СБОРОК</div>
                </div>
                <div class="stat-cyber-item">
                    <div class="stat-cyber-number" data-target="50234">0</div>
                    <div class="stat-cyber-label">ИГРОКОВ</div>
                </div>
            </div>
<a href="https://store.steampowered.com/app/570/Dota_2//" target="_blank" class="cyber-cta" style="text-decoration: none;">
    <span>НАЧАТЬ ИГРУ</span>
    <i class="fas fa-arrow-right"></i>
</a>
        </div>
    </div>

    <!-- Карточки меты с неоном -->
    <div class="section-title-cyber">
        <i class="fas fa-chart-line"></i>
        <h2>ТЕКУЩАЯ МЕТА</h2>
        <div class="title-line"></div>
    </div>
    
    <div class="meta-grid">
        <div class="meta-card" data-hero="pudge">
            <div class="meta-card-glow"></div>
            <div class="meta-card-inner">
                <div class="meta-rank">#1</div>
                <img class="meta-hero-img" src="https://cdn.cloudflare.steamstatic.com/apps/dota2/images/dota_react/heroes/pudge.png">
                <div class="meta-hero-name">PUDGE</div>
                <div class="meta-stats">
                    <span class="meta-win"><i class="fas fa-trophy"></i> 54.7% WR</span>
                    <span class="meta-pick"><i class="fas fa-users"></i> 48.2% Pick</span>
                </div>
                <div class="meta-bar">
                    <div class="meta-bar-fill" style="width: 87%"></div>
                </div>
                <div class="meta-trend up"><i class="fas fa-arrow-up"></i> +5.2% за неделю</div>
            </div>
        </div>
        
        <div class="meta-card" data-hero="morphling">
            <div class="meta-card-glow"></div>
            <div class="meta-card-inner">
                <div class="meta-rank">#2</div>
                <img class="meta-hero-img" src="https://cdn.cloudflare.steamstatic.com/apps/dota2/images/dota_react/heroes/morphling.png">
                <div class="meta-hero-name">MORPHLING</div>
                <div class="meta-stats">
                    <span class="meta-win"><i class="fas fa-trophy"></i> 53.2% WR</span>
                    <span class="meta-pick"><i class="fas fa-users"></i> 42.1% Pick</span>
                </div>
                <div class="meta-bar">
                    <div class="meta-bar-fill" style="width: 79%"></div>
                </div>
                <div class="meta-trend up"><i class="fas fa-arrow-up"></i> +3.8% за неделю</div>
            </div>
        </div>
        
        <div class="meta-card" data-hero="puck">
            <div class="meta-card-glow"></div>
            <div class="meta-card-inner">
                <div class="meta-rank">#3</div>
                <img class="meta-hero-img" src="https://cdn.cloudflare.steamstatic.com/apps/dota2/images/dota_react/heroes/puck.png">
                <div class="meta-hero-name">PUCK</div>
                <div class="meta-stats">
                    <span class="meta-win"><i class="fas fa-trophy"></i> 52.8% WR</span>
                    <span class="meta-pick"><i class="fas fa-users"></i> 38.5% Pick</span>
                </div>
                <div class="meta-bar">
                    <div class="meta-bar-fill" style="width: 73%"></div>
                </div>
                <div class="meta-trend down"><i class="fas fa-arrow-down"></i> -1.2% за неделю</div>
            </div>
        </div>
    </div>

    <!-- Актуальные новости меты -->
    <div class="section-title-cyber">
        <i class="fas fa-fire"></i>
        <h2>ГОРЯЧИЕ НОВОСТИ МЕТЫ</h2>
        <div class="title-line"></div>
    </div>
    
    <div class="news-meta-grid">
        <div class="news-meta-card">
            <div class="news-meta-icon"><i class="fas fa-skull"></i></div>
            <div class="news-meta-content">
                <div class="news-meta-title">НАКАНУНЕ ПАТЧА 7.42</div>
                <div class="news-meta-text">Разработчики анонсировали масштабное обновление с переработкой 20+ героев</div>
                <div class="news-meta-time"><i class="fas fa-clock"></i> 2 часа назад</div>
            </div>
        </div>
        <div class="news-meta-card">
            <div class="news-meta-icon"><i class="fas fa-chart-simple"></i></div>
            <div class="news-meta-content">
                <div class="news-meta-title">ТОП-5 ГЕРОЕВ НЕДЕЛИ</div>
                <div class="news-meta-text">Lina, Marci и Dawnbreaker лидируют по винрейту в Immortal ранге</div>
                <div class="news-meta-time"><i class="fas fa-clock"></i> 5 часов назад</div>
            </div>
        </div>
        <div class="news-meta-card">
            <div class="news-meta-icon"><i class="fas fa-trophy"></i></div>
            <div class="news-meta-content">
                <div class="news-meta-title">THE INTERNATIONAL 2026</div>
                <div class="news-meta-text">Призовой фонд уже превысил $3.5 миллиона долларов</div>
                <div class="news-meta-time"><i class="fas fa-clock"></i> Вчера</div>
            </div>
        </div>
    </div>

    <!-- Достижения сообщества -->
    <div class="section-title-cyber">
        <i class="fas fa-award"></i>
        <h2>ДОСТИЖЕНИЯ СООБЩЕСТВА</h2>
        <div class="title-line"></div>
    </div>
    
    <div class="achievements-grid">
        <div class="achievement-card">
            <div class="achievement-icon"><i class="fas fa-crown"></i></div>
            <div class="achievement-stat">1,234</div>
            <div class="achievement-label"><?= __('players_in_top') ?></div>
        </div>
        <div class="achievement-card">
            <div class="achievement-icon"><i class="fas fa-code-branch"></i></div>
            <div class="achievement-stat">5,678</div>
            <div class="achievement-label"><?= __('unique_builds') ?></div><div class="achievement-label"><?= __('hours_played') ?></div>
        </div>
        <div class="achievement-card">
            <div class="achievement-icon"><i class="fas fa-clock"></i></div>
            <div class="achievement-stat">2.5M</div>
            <div class="achievement-label"><?= __('hours_played') ?></div>
        </div>
        <div class="achievement-card">
            <div class="achievement-icon"><i class="fas fa-globe"></i></div>
            <div class="achievement-stat">150+</div>
            <div class="achievement-label">СТРАН</div>
        </div>
    </div>
</div>
    
    <!-- ГЕРОИ -->
    <div id="heroes-page" class="content-section">
        <div class="heroes-container">
            <div class="heroes-header-modern">
                <div class="heroes-title-block"><span class="heroes-icon">⚔️</span><h2 class="heroes-title-modern">ГАЛЕРЕЯ ГЕРОЕВ</h2><span class="heroes-count" id="heroesCount">0</span></div>
                <div class="heroes-actions"><button class="cyber-btn random-hero-btn" id="randomHeroBtn"><i class="fas fa-dice-d6"></i> СЛУЧАЙНЫЙ ГЕРОЙ</button></div>
            </div>
            <div class="filters-panel">
                <div class="filter-group"><div class="filter-label"><i class="fas fa-filter"></i> АТРИБУТ</div><div class="attr-filters"><button class="filter-btn active" data-attr="all">ВСЕ</button><button class="filter-btn" data-attr="str"><i class="fas fa-fist-raised"></i> СИЛА</button><button class="filter-btn" data-attr="agi"><i class="fas fa-magic"></i> ЛОВКОСТЬ</button><button class="filter-btn" data-attr="int"><i class="fas fa-brain"></i> ИНТЕЛЛЕКТ</button><button class="filter-btn" data-attr="all"><i class="fas fa-sync-alt"></i> УНИВЕРСАЛ</button></div></div>
                <div class="filter-group"><div class="filter-label"><i class="fas fa-chart-simple"></i> СЛОЖНОСТЬ</div><div class="difficulty-filters"><button class="diff-btn active" data-diff="all">ВСЕ</button><button class="diff-btn" data-diff="1"><i class="fas fa-star"></i> 1 ★</button><button class="diff-btn" data-diff="2"><i class="fas fa-star"></i><i class="fas fa-star"></i> 2 ★★</button><button class="diff-btn" data-diff="3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> 3 ★★★</button></div></div>
                <div class="filter-group"><div class="filter-label"><i class="fas fa-arrow-down-wide-short"></i> СОРТИРОВКА</div><div class="sort-filters"><button class="sort-btn active" data-sort="name">ПО ИМЕНИ</button><button class="sort-btn" data-sort="complexity">ПО СЛОЖНОСТИ</button><button class="sort-btn" data-sort="attr">ПО АТРИБУТУ</button></div></div>
            </div>
            <div class="search-bar-modern"><i class="fas fa-search search-icon-modern"></i><input type="text" id="heroSearchModern" placeholder="ПОИСК ГЕРОЯ..."><button class="clear-search" id="clearSearch"><i class="fas fa-times"></i></button></div>
            <div id="heroGridModern" class="heroes-grid-modern"></div>
            <div id="loadingHeroesModern" class="loading-modern"><div class="cyber-spinner"></div><p>ЗАГРУЗКА ГЕРОЕВ...</p></div>
            <div id="noResults" class="no-results" style="display: none;"><i class="fas fa-skull"></i><h3>ГЕРОЙ НЕ НАЙДЕН</h3><p>Попробуй изменить параметры поиска</p></div>
        </div>
    </div>
    
    <!-- СБОРКИ - КРАСИВАЯ ВЕРСИЯ -->
    <div id="builds-page" class="content-section">
        <style>
            /* ========== КИБЕРПАНК СБОРКИ - ULTRA EDITION ========== */
            .builds-hero {
                text-align: center;
                margin-bottom: 50px;
                position: relative;
            }
            .builds-main-title {
                font-size: 2.8rem;
                font-family: 'Orbitron', monospace;
                background: var(--gradient-cyber);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                display: inline-block;
                padding: 0 35px;
                letter-spacing: 4px;
                animation: titlePulse 2s ease-in-out infinite;
                position: relative;
            }
            .builds-main-title::before {
                content: '⌘';
                position: absolute;
                left: -15px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 2rem;
                background: none;
                -webkit-text-fill-color: var(--neon-cyan);
                opacity: 0.8;
            }
            .builds-main-title::after {
                content: '⌘';
                position: absolute;
                right: -15px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 2rem;
                background: none;
                -webkit-text-fill-color: var(--neon-pink);
                opacity: 0.8;
            }
            @keyframes titlePulse {
                0%, 100% { filter: drop-shadow(0 0 5px rgba(0,244,255,0.3)); text-shadow: 0 0 10px rgba(0,244,255,0.3); }
                50% { filter: drop-shadow(0 0 25px rgba(0,244,255,0.7)); text-shadow: 0 0 25px rgba(0,244,255,0.7); }
            }
            .builds-main-title i {
                background: none;
                -webkit-text-fill-color: var(--neon-cyan);
                margin-right: 12px;
                animation: iconSpin 3s infinite linear;
            }
            @keyframes iconSpin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            .builds-subtitle {
                color: #a0a0c0;
                margin-top: 15px;
                font-size: 1rem;
                letter-spacing: 2px;
            }
            .builds-subtitle i {
                color: var(--neon-pink);
                margin: 0 10px;
                animation: pulse 1.5s infinite;
            }
            
            /* Статистика сборок */
            .builds-stats-bar {
                display: flex;
                justify-content: center;
                gap: 50px;
                margin-bottom: 40px;
                padding: 20px 35px;
                background: linear-gradient(135deg, rgba(0,244,255,0.08), rgba(255,42,109,0.05));
                border-radius: 60px;
                border: 1px solid rgba(0,244,255,0.25);
                backdrop-filter: blur(10px);
            }
            .builds-stat-item {
                text-align: center;
                position: relative;
            }
            .builds-stat-number {
                font-size: 2rem;
                font-weight: 800;
                font-family: 'Orbitron', monospace;
                color: var(--neon-cyan);
                text-shadow: 0 0 20px var(--neon-cyan);
            }
            .builds-stat-label {
                font-size: 0.7rem;
                color: #a0a0c0;
                text-transform: uppercase;
                letter-spacing: 2px;
                margin-top: 5px;
            }
            
            /* Фильтры сборок */
            .builds-filters {
                display: flex;
                justify-content: center;
                gap: 18px;
                flex-wrap: wrap;
                margin-bottom: 45px;
                padding: 18px 35px;
                background: rgba(0, 244, 255, 0.05);
                border-radius: 60px;
                border: 1px solid rgba(0, 244, 255, 0.25);
                backdrop-filter: blur(8px);
            }
            .build-filter-btn {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(0, 244, 255, 0.35);
                color: #c0c0e0;
                padding: 10px 28px;
                border-radius: 40px;
                font-family: 'Orbitron', monospace;
                font-size: 0.85rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
                position: relative;
                overflow: hidden;
            }
            .build-filter-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(0,244,255,0.2), transparent);
                transition: left 0.5s;
            }
            .build-filter-btn:hover::before { left: 100%; }
            .build-filter-btn i { margin-right: 10px; }
            .build-filter-btn:hover {
                border-color: var(--neon-cyan);
                color: white;
                transform: translateY(-3px);
                box-shadow: 0 5px 20px rgba(0,244,255,0.3);
            }
            .build-filter-btn.active {
                background: linear-gradient(135deg, #00f4ff, #c084fc);
                border-color: #00f4ff;
                color: white;
                box-shadow: 0 0 30px rgba(0,244,255,0.5);
            }
            
            /* Сетка сборок */
            .builds-grid-pro {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(420px, 1fr));
                gap: 35px;
                margin-top: 20px;
            }
            
            /* Карточка сборки */
            .build-pro-card {
                background: rgba(8, 8, 18, 0.92);
                backdrop-filter: blur(15px);
                border-radius: 32px;
                overflow: hidden;
                transition: all 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1);
                border: 1px solid rgba(0, 244, 255, 0.3);
                position: relative;
                cursor: pointer;
            }
            .build-pro-card::before {
                content: '';
                position: absolute;
                top: -2px;
                left: -2px;
                right: -2px;
                bottom: -2px;
                background: linear-gradient(45deg, #00f4ff, #c084fc, #ff2a6d, #00f4ff);
                border-radius: 34px;
                opacity: 0;
                transition: opacity 0.5s;
                z-index: -1;
            }
            .build-pro-card:hover::before {
                opacity: 0.4;
            }
            .build-pro-card:hover {
                transform: translateY(-15px) scale(1.02);
                border-color: transparent;
                box-shadow: 0 30px 60px rgba(0,244,255,0.4);
            }
            
            /* Шапка карточки */
            .build-pro-header {
                background: linear-gradient(135deg, rgba(0,244,255,0.18), rgba(255,42,109,0.1));
                padding: 25px;
                display: flex;
                align-items: center;
                gap: 22px;
                border-bottom: 1px solid rgba(0,244,255,0.2);
                position: relative;
            }
            .build-pro-header::after {
                content: '';
                position: absolute;
                bottom: -1px;
                left: 10%;
                width: 80%;
                height: 2px;
                background: linear-gradient(90deg, transparent, #00f4ff, #ff2a6d, transparent);
            }
            .build-pro-hero-img {
                width: 95px;
                height: 95px;
                border-radius: 50%;
                object-fit: cover;
                border: 3px solid var(--neon-cyan);
                box-shadow: 0 0 30px rgba(0,244,255,0.5);
                transition: all 0.4s;
                background: #0a0a1a;
            }
            .build-pro-card:hover .build-pro-hero-img {
                transform: scale(1.1) rotate(8deg);
                box-shadow: 0 0 50px rgba(0,244,255,0.9);
                border-color: #ffd700;
            }
            .build-pro-info { flex: 1; }
            .build-pro-name {
                font-size: 1.8rem;
                font-weight: 800;
                background: linear-gradient(135deg, #fff, #c0c0ff);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                font-family: 'Orbitron', monospace;
                letter-spacing: 1px;
            }
            .build-pro-player {
                color: var(--neon-cyan);
                font-size: 0.85rem;
                margin-top: 6px;
            }
            .build-pro-player i {
                margin-right: 6px;
                color: var(--neon-yellow);
                animation: starGlow 1.5s infinite;
            }
            @keyframes starGlow {
                0%, 100% { text-shadow: 0 0 0px #ffd700; }
                50% { text-shadow: 0 0 8px #ffd700; }
            }
            .build-pro-role {
                display: inline-block;
                padding: 5px 18px;
                border-radius: 25px;
                font-size: 0.7rem;
                font-weight: 700;
                margin-top: 10px;
                font-family: 'Orbitron', monospace;
                backdrop-filter: blur(4px);
                transition: all 0.3s;
            }
            .build-pro-card:hover .build-pro-role {
                transform: scale(1.05);
            }
            .role-carry-pro { background: linear-gradient(135deg, rgba(255,70,70,0.5), rgba(255,70,70,0.15)); color: #ff6b6b; border: 1px solid #ff6b6b; box-shadow: 0 0 15px rgba(255,70,70,0.3); }
            .role-mid-pro { background: linear-gradient(135deg, rgba(157,78,221,0.5), rgba(157,78,221,0.15)); color: #c084fc; border: 1px solid #c084fc; box-shadow: 0 0 15px rgba(192,132,252,0.3); }
            .role-offlane-pro { background: linear-gradient(135deg, rgba(0,244,255,0.5), rgba(0,244,255,0.15)); color: #00f4ff; border: 1px solid #00f4ff; box-shadow: 0 0 15px rgba(0,244,255,0.3); }
            .role-support-pro { background: linear-gradient(135deg, rgba(74,222,128,0.5), rgba(74,222,128,0.15)); color: #4ade80; border: 1px solid #4ade80; box-shadow: 0 0 15px rgba(74,222,128,0.3); }
            
            /* Предметы */
            .build-pro-items {
                padding: 25px;
            }
            .items-label-pro {
                color: #b0b0d0;
                font-size: 0.75rem;
                letter-spacing: 3px;
                margin-bottom: 18px;
                text-transform: uppercase;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            .items-label-pro i {
                color: var(--neon-cyan);
                animation: iconPulse 1s infinite;
            }
            @keyframes iconPulse {
                0%, 100% { opacity: 0.7; }
                50% { opacity: 1; text-shadow: 0 0 5px var(--neon-cyan); }
            }
            .items-grid-pro {
                display: flex;
                gap: 14px;
                flex-wrap: wrap;
                margin-bottom: 20px;
            }
            .items-grid-pro img {
                width: 62px;
                height: 62px;
                border-radius: 16px;
                background: linear-gradient(135deg, rgba(0,0,0,0.7), rgba(20,20,40,0.7));
                transition: all 0.3s;
                cursor: pointer;
                border: 1px solid rgba(0,244,255,0.4);
            }
            .items-grid-pro img:hover {
                transform: scale(1.25) translateY(-10px) rotate(5deg);
                box-shadow: 0 0 30px rgba(0,244,255,0.7);
                border-color: var(--neon-cyan);
            }
            
            /* Тултип для предметов */
            .item-tooltip-pro {
                position: fixed;
                background: rgba(0,0,0,0.95);
                backdrop-filter: blur(12px);
                border: 1px solid var(--neon-cyan);
                border-radius: 12px;
                padding: 8px 16px;
                font-size: 0.8rem;
                color: white;
                font-family: 'Orbitron', monospace;
                pointer-events: none;
                z-index: 10000;
                white-space: nowrap;
                box-shadow: 0 0 20px rgba(0,244,255,0.3);
                letter-spacing: 1px;
            }
            
            /* Порядок скиллов */
            .build-pro-skills {
                background: rgba(0, 244, 255, 0.05);
                border-radius: 20px;
                padding: 18px;
                margin: 0 25px 20px 25px;
                border: 1px solid rgba(0,244,255,0.12);
            }
            .skills-title {
                color: var(--neon-yellow);
                font-size: 0.7rem;
                letter-spacing: 2px;
                margin-bottom: 12px;
                font-family: 'Orbitron', monospace;
            }
            .skill-order {
                display: flex;
                gap: 12px;
                flex-wrap: wrap;
            }
            .skill-badge {
                background: rgba(0,0,0,0.6);
                border-radius: 25px;
                padding: 6px 16px;
                font-size: 0.75rem;
                color: #c0c0e0;
                border: 1px solid rgba(0,244,255,0.3);
                transition: all 0.2s;
                font-family: monospace;
            }
            .skill-badge:hover {
                border-color: var(--neon-cyan);
                color: white;
                transform: translateY(-2px);
                background: rgba(0,244,255,0.1);
            }
            
            /* Статистика */
            .build-pro-stats {
                display: flex;
                justify-content: space-around;
                margin: 0 25px 20px 25px;
                padding: 15px 0;
                background: rgba(0, 244, 255, 0.04);
                border-radius: 20px;
            }
            .build-pro-stat {
                text-align: center;
                flex: 1;
            }
            .build-pro-stat-value {
                font-size: 1.3rem;
                font-weight: bold;
                color: var(--neon-yellow);
                font-family: 'Orbitron', monospace;
                text-shadow: 0 0 10px rgba(255,215,0,0.4);
            }
            .build-pro-stat-label {
                font-size: 0.65rem;
                color: #a0a0c0;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            
            /* Like/Dislike кнопки */
            .build-actions {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin: 15px 25px;
                padding: 12px 0;
                border-top: 1px solid rgba(0,244,255,0.12);
                border-bottom: 1px solid rgba(0,244,255,0.12);
            }
            .like-btn, .fav-btn {
                background: rgba(255,255,255,0.05);
                border: none;
                padding: 8px 20px;
                border-radius: 30px;
                color: #b0b0d0;
                font-family: 'Orbitron', monospace;
                font-size: 0.75rem;
                cursor: pointer;
                transition: all 0.3s;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .like-btn:hover { background: rgba(255,70,70,0.25); color: #ff6b6b; transform: scale(1.05); }
            .like-btn.liked { background: rgba(255,70,70,0.35); color: #ff6b6b; border: 1px solid #ff6b6b; }
            .fav-btn:hover { background: rgba(0,244,255,0.2); color: var(--neon-cyan); transform: scale(1.05); }
            .fav-btn.faved { background: rgba(0,244,255,0.3); color: var(--neon-cyan); border: 1px solid var(--neon-cyan); }
            .like-count { font-size: 0.75rem; font-weight: bold; }
            
            /* Кнопка копирования */
            .copy-build-pro {
                margin: 0 25px 25px 25px;
                text-align: center;
            }
            .copy-btn-pro {
                background: linear-gradient(135deg, rgba(0,244,255,0.2), rgba(255,42,109,0.2));
                border: 1px solid var(--neon-cyan);
                color: var(--neon-cyan);
                padding: 12px 25px;
                border-radius: 40px;
                font-family: 'Orbitron', monospace;
                font-size: 0.8rem;
                font-weight: bold;
                cursor: pointer;
                transition: all 0.3s;
                width: 100%;
                position: relative;
                overflow: hidden;
            }
            .copy-btn-pro::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: left 0.5s;
            }
            .copy-btn-pro:hover::before { left: 100%; }
            .copy-btn-pro:hover {
                background: linear-gradient(135deg, #00f4ff, #ff2a6d);
                color: white;
                transform: translateY(-3px);
                box-shadow: 0 0 30px rgba(0,244,255,0.6);
            }
            
            /* Анимация появления */
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(40px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .build-pro-card {
                animation: fadeInUp 0.6s ease forwards;
                opacity: 0;
            }
            .build-pro-card:nth-child(1) { animation-delay: 0.05s; }
            .build-pro-card:nth-child(2) { animation-delay: 0.12s; }
            .build-pro-card:nth-child(3) { animation-delay: 0.19s; }
            .build-pro-card:nth-child(4) { animation-delay: 0.26s; }
            .build-pro-card:nth-child(5) { animation-delay: 0.33s; }
            .build-pro-card:nth-child(6) { animation-delay: 0.40s; }
            
            @media (max-width: 900px) {
                .builds-grid-pro { grid-template-columns: 1fr; }
                .builds-stats-bar { flex-wrap: wrap; gap: 25px; }
                .builds-main-title { font-size: 1.8rem; }
                .builds-main-title::before, .builds-main-title::after { display: none; }
            }
         /* ========== УЛЬТРА-БЕЛЫЙ РЕЖИМ ДЛЯ МАКСИМАЛЬНОЙ ВИДИМОСТИ ========== */
        
        /* ГЛОБАЛЬНО - ВЕСЬ ТЕКСТ БЕЛЫЙ */
        body, html, * {
            color-scheme: light dark;
        }
        
        /* Основной текст */
        body, p, div, span, li, .text, .content, 
        .hero-subtitle, .subtitle, .builds-subtitle,
        .news-text, .guide-list li, .pulse-stats,
        .hero-stat-label, .build-stat-label {
            color: #ffffff !important;
        }
        
        /* ВСЕ ЗАГОЛОВКИ БЕЛЫЕ */
        h1, h2, h3, h4, h5, h6, 
        .hero-title, .welcome-title, .section-title-cyber h2,
        .builds-title, .guides-title, .news-title-main,
        .meta-hero-name, .pulse-name, .hero-name-modern,
        .build-hero-name, .guide-title, .news-title,
        .card-title, .meta-title, .builds-main-title {
            color: #ffffff !important;
            text-shadow: 0 0 10px rgba(0,244,255,0.3);
        }
        
        /* ========== ПРОФИЛЬ (САМОЕ ВАЖНОЕ) ========== */
        /* Никнейм - ОГРОМНЫЙ БЕЛЫЙ */
        .user-name, 
        .username,
        .dropdown-username,
        .user-text .username,
        .user-info .user-name,
        .profile-username {
            color: #ffffff !important;
            font-weight: 900 !important;
            font-size: 1.1rem !important;
            text-shadow: 0 0 15px rgba(0,244,255,0.8) !important;
            letter-spacing: 1px !important;
        }
        
        /* Ранг - ЗОЛОТОЙ С БЛЕСКОМ */
        .user-rank span,
        .dropdown-rank,
        .user-text .rank,
        .rank {
            color: #ffd700 !important;
            font-weight: 700 !important;
            text-shadow: 0 0 10px rgba(255,215,0,0.5) !important;
        }
        
        /* MMR - НЕОНОВЫЙ */
        .user-mmr, .mmr-value {
            color: #00f4ff !important;
            background: linear-gradient(135deg, rgba(0,244,255,0.2), rgba(0,244,255,0.05));
            padding: 3px 10px;
            border-radius: 30px;
            font-weight: 800;
            text-shadow: 0 0 8px rgba(0,244,255,0.5);
        }
        
        /* ========== ВЫПАДАЮЩЕЕ МЕНЮ ========== */
        .dropdown-menu {
            background: rgba(5, 5, 15, 0.98) !important;
            backdrop-filter: blur(20px);
            border: 1px solid #00f4ff;
        }
        
        .dropdown-item span {
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 0.95rem;
        }
        
        .dropdown-item i:first-child {
            color: #00f4ff !important;
            font-size: 1.2rem;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(90deg, rgba(0,244,255,0.15), transparent);
        }
        
        .dropdown-item:hover span {
            color: #00f4ff !important;
            text-shadow: 0 0 5px #00f4ff;
        }
        
        .logout-item:hover span,
        .logout-item:hover i:first-child {
            color: #ff2a6d !important;
        }
        
        /* ========== НАВИГАЦИЯ (МЕНЮ СВЕРХУ) ========== */
        .nav-links a {
            color: #e0e0ff !important;
            font-weight: 600;
        }
        
        .nav-links a:hover {
            color: #ffffff !important;
            text-shadow: 0 0 10px #00f4ff;
        }
        
        .nav-links a.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, rgba(0,244,255,0.2), rgba(255,42,109,0.1));
            border-color: #00f4ff;
        }
        
        /* ========== КАРТОЧКИ И БЛОКИ ========== */
        .stat-card, .guide-card, .news-card, .build-card,
        .meta-card-inner, .pulse-card, .achievement-card,
        .build-pro-card, .guide-card-ultra, .news-card-ultra {
            background: rgba(10, 10, 26, 0.95) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,244,255,0.2);
        }
        
        .stat-number, .build-stat-value, .achievement-stat {
            color: #ffffff !important;
            font-weight: 800;
            text-shadow: 0 0 10px rgba(0,244,255,0.5);
        }
        
        /* ========== ГЕРОИ ========== */
        .hero-name-modern, .hero-name {
            color: #ffffff !important;
            font-weight: 800;
            text-shadow: 0 0 8px rgba(0,244,255,0.5);
        }
        
        .hero-stat-value {
            color: #00f4ff !important;
            font-weight: 700;
        }
        
        /* ========== СБОРКИ ========== */
        .build-pro-name, .build-hero-name {
            color: #ffffff !important;
            background: linear-gradient(135deg, #fff, #c0c0ff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: none;
        }
        
        .build-pro-player {
            color: #00f4ff !important;
        }
        
        /* ========== НОВОСТИ ========== */
        .news-title, .news-meta-title {
            color: #ffffff !important;
            font-weight: 800;
        }
        
        .news-text, .news-meta-text {
            color: #d0d0e0 !important;
        }
        
        .news-date, .news-meta-time {
            color: #00f4ff !important;
        }
        
        /* ========== ГАЙДЫ ========== */
        .guide-title, .card-title {
            color: #ffffff !important;
        }
        
        .guide-list li {
            color: #e0e0f0 !important;
        }
        
        .guide-list li i {
            color: #00f4ff !important;
        }
        
        /* ========== ИНПУТЫ И ФОРМЫ ========== */
        input, textarea, select {
            color: #ffffff !important;
            background: rgba(10, 10, 26, 0.95) !important;
            border-color: rgba(0,244,255,0.3) !important;
        }
        
        input::placeholder, textarea::placeholder {
            color: #8888bb !important;
        }
        
        input:focus, textarea:focus {
            border-color: #00f4ff !important;
            box-shadow: 0 0 15px rgba(0,244,255,0.3);
        }
        
        /* ========== КНОПКИ ========== */
        .login-btn, .btn-register, .cyber-cta {
            color: #0a0a1a !important;
            font-weight: 800;
        }
        
        .btn-login {
            color: #00f4ff !important;
            border-color: #00f4ff;
        }
        
        .btn-login:hover {
            color: #0a0a1a !important;
            background: #00f4ff;
        }
        
        /* ========== ЛОГОТИП ========== */
        .logo, .logo span {
            background: linear-gradient(135deg, #00f4ff, #c084fc, #ff2a6d);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* ========== СТАТИСТИКА И ЦИФРЫ ========== */
        .stat-cyber-number, .hero-stat-value, .build-pro-stat-value {
            color: #ffffff !important;
            text-shadow: 0 0 15px rgba(0,244,255,0.6);
        }
        
        /* ========== ДОПОЛНИТЕЛЬНО - ВСЁ БЕЛОЕ ========== */
        .welcome-card p, .hero-stats .hero-stat-label,
        .filter-label, .items-label, .skills-title,
        .news-category, .news-tag {
            color: #ffffff !important;
        }
        
        /* Ссылки */
        a:not(.btn-login):not(.btn-register):not(.dropdown-item) {
            color: #00f4ff !important;
        }
        
        a:hover:not(.btn-login):not(.btn-register) {
            color: #ffffff !important;
            text-shadow: 0 0 8px #00f4ff;
        }
        
        /* Специально для мобилок - чтоб точно всё видно */
        @media (max-width: 768px) {
            .user-name, .username, .dropdown-username {
                font-size: 0.9rem !important;
            }
            body, p, span, div {
                color: #ffffff !important;
            }
        }
        
        /* ПОСЛЕДНИЙ ШТРИХ - ГАРАНТИЯ БЕЛИЗНЫ */
        .user-profile .user-text .username,
        .user-profile .user-info .user-name,
        #profileBtn + div .username,
        header .username,
        .top-header .username,
        .user-section .username {
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        </style>

        <div class="builds-hero">
            <h2 class="builds-main-title"><i class="fas fa-crown"></i> ПРО-СБОРКИ 7.41</h2>
            <p class="builds-subtitle"><i class="fas fa-chart-line"></i> ТОПОВЫЕ БИЛДЫ ОТ ЛУЧШИХ ИГРОКОВ МИРА <i class="fas fa-trophy"></i></p>
        </div>

        <!-- Статистика -->
        <div class="builds-stats-bar">
            <div class="builds-stat-item"><div class="builds-stat-number" id="totalBuildsCount">6</div><div class="builds-stat-label">ВСЕГО СБОРОК</div></div>
            <div class="builds-stat-item"><div class="builds-stat-number" id="totalLikesCount">0</div><div class="builds-stat-label">ВСЕГО ЛАЙКОВ</div></div>
            <div class="builds-stat-item"><div class="builds-stat-number" id="favedCount">0</div><div class="builds-stat-label">В ИЗБРАННОМ</div></div>
        </div>

        <!-- Фильтры -->
        <div class="builds-filters">
            <button class="build-filter-btn active" data-role="all"><i class="fas fa-globe"></i> ВСЕ</button>
            <button class="build-filter-btn" data-role="carry"><i class="fas fa-crown"></i> КЕРРИ</button>
            <button class="build-filter-btn" data-role="mid"><i class="fas fa-magic"></i> МИД</button>
            <button class="build-filter-btn" data-role="offlane"><i class="fas fa-shield"></i> ОФФЛЕЙН</button>
            <button class="build-filter-btn" data-role="support"><i class="fas fa-hand-peace"></i> САППОРТ</button>
        </div>

        <div class="builds-grid-pro" id="buildsGrid"></div>
    </div>

    <!-- ГАЙДЫ  -->
    <div id="guides-page" class="content-section">
        <div class="guides-header">
            <div class="guides-glow"></div>
            <h2 class="guides-title-ultra">
                <i class="fas fa-dragon"></i> 
                <span class="title-text">ГИДЫ ЭЛИТЫ</span>
                <i class="fas fa-dragon"></i>
            </h2>
            <p class="guides-subtitle-ultra">
                <span class="subtitle-line">⚔️</span>
                ПРОКАЧАЙ СВОЙ СКИЛЛ ОТ 0 ДО ПРО
                <span class="subtitle-line">⚔️</span>
            </p>
        </div>

        <div class="guides-grid-ultra">
            <!-- КАРТОЧКА 1 - НОВИЧОК -->
            <div class="guide-card-ultra" data-level="beginner">
                <div class="card-border-glow"></div>
                <div class="card-header">
                    <div class="card-icon-wrapper">
                        <div class="card-icon-bg">
                            <i class="fas fa-seedling"></i>
                        </div>
                    </div>
                    <div class="card-level-badge beginner-badge">
                        <i class="fas fa-star-of-life"></i> НОВИЧОК
                    </div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">С ЧЕГО НАЧАТЬ?</h3>
                    <div class="card-divider"></div>
                    <ul class="guide-list-ultra">
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Выбирай героев с 1-2 звёздами сложности</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Покупай курьера и варды в первые минуты</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Не умирай без причины — лучше фармить</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Сосредоточься на одной роли первые 100 игр</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Смотри мини-карту каждые 5-10 секунд</span></li>
                    </ul>
                </div>
                <div class="card-footer">
                    <button class="guide-btn-ultra beginner-btn" onclick="showGuide('beginner')">
                        <span>ПОДРОБНЕЕ</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                <div class="card-stats">
                    <div class="stat"><i class="fas fa-eye"></i> 12.4K</div>
                    <div class="stat"><i class="fas fa-thumbs-up"></i> 2.3K</div>
                </div>
            </div>

            <!-- КАРТОЧКА 2 - СРЕДНИЙ -->
            <div class="guide-card-ultra" data-level="intermediate">
                <div class="card-border-glow"></div>
                <div class="card-header">
                    <div class="card-icon-wrapper">
                        <div class="card-icon-bg">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="card-level-badge intermediate-badge">
                        <i class="fas fa-chart-simple"></i> ПРОДВИНУТЫЙ
                    </div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">КАК ВЫИГРЫВАТЬ ДРАКИ</h3>
                    <div class="card-divider"></div>
                    <ul class="guide-list-ultra">
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Стой за танками или инициируй сзади</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Smoke + вард = бесплатные киллы</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Жди 3+ целей для ультимейта</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Покупай Dust против невидимых героев</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Контролируй руну каждые 2 минуты</span></li>
                    </ul>
                </div>
                <div class="card-footer">
                    <button class="guide-btn-ultra intermediate-btn" onclick="showGuide('intermediate')">
                        <span>ПОДРОБНЕЕ</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                <div class="card-stats">
                    <div class="stat"><i class="fas fa-eye"></i> 8.7K</div>
                    <div class="stat"><i class="fas fa-thumbs-up"></i> 1.8K</div>
                </div>
            </div>

            <!-- КАРТОЧКА 3 - ПРО -->
            <div class="guide-card-ultra" data-level="advanced">
                <div class="card-border-glow"></div>
                <div class="card-header">
                    <div class="card-icon-wrapper">
                        <div class="card-icon-bg">
                            <i class="fas fa-crown"></i>
                        </div>
                    </div>
                    <div class="card-level-badge advanced-badge">
                        <i class="fas fa-skull"></i> ЭЛИТА
                    </div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">LATE-GAME И МАКРО</h3>
                    <div class="card-divider"></div>
                    <ul class="guide-list-ultra">
                        <li><i class="fas fa-chevron-circle-right"></i> <span>После 40 мин: BKB → Satanic/Heart</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Не фарми в одиночку — пушь с командой</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Бери Roshan каждые 8–10 минут</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Выиграл драку — сразу пушь high-ground</span></li>
                        <li><i class="fas fa-chevron-circle-right"></i> <span>Трекинг ультимейтов врагов</span></li>
                    </ul>
                </div>
                <div class="card-footer">
                    <button class="guide-btn-ultra advanced-btn" onclick="showGuide('advanced')">
                        <span>ПОДРОБНЕЕ</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                <div class="card-stats">
                    <div class="stat"><i class="fas fa-eye"></i> 5.2K</div>
                    <div class="stat"><i class="fas fa-thumbs-up"></i> 987</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- НОВОСТИ  -->
    <div id="news-page" class="content-section">
        <div class="news-header-ultra">
            <div class="news-header-glow"></div>
            <div class="news-header-badge">
                <i class="fas fa-bolt"></i> HOT UPDATES <i class="fas fa-bolt"></i>
            </div>
            <h2 class="news-title-ultra">
                <span class="title-border">⌘</span>
                ПОСЛЕДНИЕ НОВОСТИ
                <span class="title-border">⌘</span>
            </h2>
            <p class="news-subtitle-ultra">СВЕЖАК ПРЯМО ИЗ ИСТОЧНИКА</p>
            <div class="news-header-line"></div>
        </div>

        <div class="news-grid-ultra">
            <!-- НОВОСТЬ 1 - ПАТЧ -->
            <div class="news-card-ultra" data-news="patch">
                <div class="news-card-glow"></div>
                <div class="news-image-wrapper">
                    <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1617791160505-6f00504e3519?auto=format&fit=crop&q=85&w=2000');">
                        <div class="news-overlay"></div>
                        <div class="news-category">
                            <i class="fas fa-code-branch"></i> ПАТЧ 7.41
                        </div>
                        <div class="news-date-ultra">
                            <i class="fas fa-calendar-alt"></i>
                            <span>25 ИЮНЯ 2026</span>
                        </div>
                    </div>
                </div>
                <div class="news-content-ultra">
                    <div class="news-icon-badge">
                        <i class="fas fa-skull-crossbones"></i>
                    </div>
                    <h3 class="news-title-ultra">FACETS ПОЛНОСТЬЮ УДАЛЕНЫ ИЗ ИГРЫ!</h3>
                    <div class="news-divider"></div>
                    <p class="news-text-ultra">Valve выпустила крупное обновление 7.41. Все Facets убраны. Innate-способности теперь не зависят от уровня других скиллов и масштабируются только от уровня героя. Добавлено 9 новых предметов.</p>
                    <div class="news-footer-ultra">
                        <div class="news-stats">
                            <span><i class="fas fa-eye"></i> 15.2K</span>
                            <span><i class="fas fa-comment"></i> 342</span>
                            <span><i class="fas fa-heart"></i> 2.1K</span>
                        </div>
                        <a href="#" class="news-readmore-ultra">
                            <span>ЧИТАТЬ ДАЛЕЕ</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- НОВОСТЬ 2 - НОВЫЕ ПРЕДМЕТЫ -->
            <div class="news-card-ultra" data-news="items">
                <div class="news-card-glow"></div>
                <div class="news-image-wrapper">
                    <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&q=85&w=2000');">
                        <div class="news-overlay"></div>
                        <div class="news-category cyan">
                            <i class="fas fa-gem"></i> НОВЫЕ ИТЕМЫ
                        </div>
                        <div class="news-date-ultra">
                            <i class="fas fa-calendar-alt"></i>
                            <span>25 ИЮНЯ 2026</span>
                        </div>
                    </div>
                </div>
                <div class="news-content-ultra">
                    <div class="news-icon-badge cyan-bg">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 class="news-title-ultra">9 НОВЫХ ПРЕДМЕТОВ В ПАТЧЕ 7.41</h3>
                    <div class="news-divider"></div>
                    <p class="news-text-ultra">Появились Consecrated Wraps, Krell's Crozier, Essence Distiller, Specialist Array, Hydra's Breath и другие. Некоторые старые предметы переработаны, Cornucopia удалён.</p>
                    <div class="news-footer-ultra">
                        <div class="news-stats">
                            <span><i class="fas fa-eye"></i> 12.8K</span>
                            <span><i class="fas fa-comment"></i> 256</span>
                            <span><i class="fas fa-heart"></i> 1.7K</span>
                        </div>
                        <a href="#" class="news-readmore-ultra">
                            <span>ЧИТАТЬ ДАЛЕЕ</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- НОВОСТЬ 3 - ПЕРЕРАБОТКА ГЕРОЯ -->
            <div class="news-card-ultra" data-news="hero">
                <div class="news-card-glow"></div>
                <div class="news-image-wrapper">
                    <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&q=85&w=2000');">
                        <div class="news-overlay"></div>
                        <div class="news-category pink">
                            <i class="fas fa-user-ninja"></i> ГЕРОИ
                        </div>
                        <div class="news-date-ultra">
                            <i class="fas fa-calendar-alt"></i>
                            <span>25 ИЮНЯ 2026</span>
                        </div>
                    </div>
                </div>
                <div class="news-content-ultra">
                    <div class="news-icon-badge pink-bg">
                        <i class="fas fa-dragon"></i>
                    </div>
                    <h3 class="news-title-ultra">LIFESTEALER ПОЛНОСТЬЮ ПЕРЕРАБОТАН</h3>
                    <div class="news-divider"></div>
                    <p class="news-text-ultra">Ghoul Frenzy стал Innate-способностью. Rage теперь даёт бонус к скорости передвижения. Многие герои получили баффы/нерфы из-за удаления Facets. Tormentor поменял позицию на карте.</p>
                    <div class="news-footer-ultra">
                        <div class="news-stats">
                            <span><i class="fas fa-eye"></i> 9.4K</span>
                            <span><i class="fas fa-comment"></i> 189</span>
                            <span><i class="fas fa-heart"></i> 1.2K</span>
                        </div>
                        <a href="#" class="news-readmore-ultra">
                            <span>ЧИТАТЬ ДАЛЕЕ</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ДОПОЛНИТЕЛЬНЫЙ БЛОК - БЫСТРЫЕ НОВОСТИ -->
        <div class="quick-news">
            <div class="quick-news-header">
                <i class="fas fa-clock"></i>
                <span>БЫСТРЫЕ НОВОСТИ</span>
                <i class="fas fa-clock"></i>
            </div>
            <div class="quick-news-grid">
                <div class="quick-news-item">
                    <span class="quick-dot"></span>
                    <span class="quick-text">Team Spirit выиграла DreamLeague Season 25</span>
                    <span class="quick-time">15 мин назад</span>
                </div>
                <div class="quick-news-item">
                    <span class="quick-dot"></span>
                    <span class="quick-text">Новый герой анонсирован на The International 2026</span>
                    <span class="quick-time">2 часа назад</span>
                </div>
                <div class="quick-news-item">
                    <span class="quick-dot"></span>
                    <span class="quick-text">MMR сброшен у всех игроков выше 8000</span>
                    <span class="quick-time">5 часов назад</span>
                </div>
            </div>
        </div>
    </div>
    
</div>

<div class="scroll-top" id="scrollTop"><i class="fas fa-arrow-up"></i></div>

<script>
// ========== ФУНКЦИИ ДЛЯ СБОРОК ==========
window.copyBuildProHandler = function(text) {
    navigator.clipboard.writeText(text).then(() => {
        canvasConfetti({ particleCount: 100, spread: 70, origin: { y: 0.7 }, colors: ['#00f4ff', '#c084fc', '#ffd700'] });
        alert('✅ Сборка скопирована в буфер обмена!\n\n' + text.substring(0, 80) + '...');
    }).catch(() => {
        // fallback для старых браузеров
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        alert('✅ Сборка скопирована в буфер обмена!');
        canvasConfetti({ particleCount: 50, spread: 50, origin: { y: 0.7 }, colors: ['#00f4ff', '#c084fc'] });
    });
};

// Ручная функция копирования для кнопок в HTML
function copyBuildPro(text) {
    copyBuildProHandler(text);
}

// Функция показа гайда
function showGuide(level) {
    const guideTexts = {
        beginner: '📚 НОВИЧОК: Начни с изучения базовых механик: лайнинг, фарм, позиционирование. Играй простых героев: Sniper, Lich, Wraith King. Смотри обучающие видео на YouTube.',
        intermediate: '📈 СРЕДНИЙ УРОВЕНЬ: Освой контролируемые руны, учись роумить между линиями. Изучай тайминги Рошана и вард-контроль. Тренируй реакцию в демо-режиме.',
        advanced: '👑 ПРОДВИНУТЫЙ: Анализируй свои реплеи, учи макро-стратегии, следи за профессиональной сценой. Тренируй микро-контроль и позиционирование в командных файтах.'
    };
    alert(guideTexts[level]);
}

document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.nav-item');
    const sections = {
        home: document.getElementById('home-page'),
        heroes: document.getElementById('heroes-page'),
        builds: document.getElementById('builds-page'),
        guides: document.getElementById('guides-page'),
        news: document.getElementById('news-page')
    };
    
    function switchPage(pageId) {
        Object.values(sections).forEach(section => { if (section) section.classList.remove('active'); });
        if (sections[pageId]) sections[pageId].classList.add('active');
        navItems.forEach(item => { item.classList.remove('active'); if (item.dataset.page === pageId) item.classList.add('active'); });
        localStorage.setItem('currentPage', pageId);
        if (pageId === 'heroes' && !window.heroesLoaded) loadHeroesModern();
    }
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            switchPage(this.dataset.page);
            window.scrollTo({ top: 500, behavior: 'smooth' });
        });
    });
    
    // === ГЕРОИ ===
    let allHeroes = [];
    let currentAttrFilter = 'all';
    let currentDiffFilter = 'all';
    let currentSort = 'name';
    let currentSearch = '';
    
    const heroGrid = document.getElementById('heroGridModern');
    const loadingDiv = document.getElementById('loadingHeroesModern');
    const noResultsDiv = document.getElementById('noResults');
    const heroesCountSpan = document.getElementById('heroesCount');
    const searchInput = document.getElementById('heroSearchModern');
    const clearSearchBtn = document.getElementById('clearSearch');
    const randomHeroBtn = document.getElementById('randomHeroBtn');
    
    async function loadHeroesModern() {
        if (!heroGrid) return;
        loadingDiv.style.display = 'block';
        heroGrid.style.display = 'none';
        noResultsDiv.style.display = 'none';
        try {
            const res = await fetch('https://api.opendota.com/api/heroes');
            const heroes = await res.json();
            allHeroes = heroes.map(hero => ({
                id: hero.id,
                name: hero.localized_name,
                rawName: hero.name.replace('npc_dota_hero_', ''),
                primaryAttr: hero.primary_attr,
                complexity: hero.complexity || 1,
                attackType: hero.attack_type || 'Melee',
                baseAgi: Math.floor(Math.random() * 20) + 15,
                baseStr: Math.floor(Math.random() * 20) + 15,
                baseInt: Math.floor(Math.random() * 20) + 15,
                baseArmor: (Math.random() * 5 + 1).toFixed(1),
                moveSpeed: Math.floor(Math.random() * 30) + 280,
            }));
            renderHeroes();
            loadingDiv.style.display = 'none';
            heroGrid.style.display = 'grid';
            window.heroesLoaded = true;
        } catch (err) {
            loadingDiv.innerHTML = '<p style="color:#ff6b9d;">❌ ОШИБКА ЗАГРУЗКИ ГЕРОЕВ</p>';
        }
    }
    
    function getFilteredAndSortedHeroes() {
        let filtered = [...allHeroes];
        if (currentAttrFilter !== 'all') filtered = filtered.filter(h => h.primaryAttr === currentAttrFilter);
        if (currentDiffFilter !== 'all') filtered = filtered.filter(h => h.complexity === parseInt(currentDiffFilter));
        if (currentSearch) filtered = filtered.filter(h => h.name.toLowerCase().includes(currentSearch.toLowerCase()));
        filtered.sort((a, b) => {
            if (currentSort === 'name') return a.name.localeCompare(b.name);
            if (currentSort === 'complexity') return a.complexity - b.complexity;
            if (currentSort === 'attr') { const order = { str: 1, agi: 2, int: 3, all: 4 }; return (order[a.primaryAttr] || 5) - (order[b.primaryAttr] || 5); }
            return 0;
        });
        return filtered;
    }
    
    function renderHeroes() {
        const filtered = getFilteredAndSortedHeroes();
        heroesCountSpan.textContent = filtered.length;
        if (filtered.length === 0) { heroGrid.style.display = 'none'; noResultsDiv.style.display = 'block'; return; }
        heroGrid.style.display = 'grid'; noResultsDiv.style.display = 'none';
        heroGrid.innerHTML = filtered.map(hero => {
            const attrClass = hero.primaryAttr === 'str' ? 'str' : hero.primaryAttr === 'agi' ? 'agi' : hero.primaryAttr === 'int' ? 'int' : 'all';
            const attrIcon = hero.primaryAttr === 'str' ? 'fa-fist-raised' : hero.primaryAttr === 'agi' ? 'fa-magic' : hero.primaryAttr === 'int' ? 'fa-brain' : 'fa-sync-alt';
            const stars = '★'.repeat(hero.complexity) + '☆'.repeat(3 - hero.complexity);
            return `<div class="hero-card-modern" data-hero-name="${hero.name}" data-hero-raw="${hero.rawName}" data-hero-attr="${hero.primaryAttr}" data-hero-complexity="${hero.complexity}">
                <div class="hero-portrait-modern" style="background-image: url('https://cdn.cloudflare.steamstatic.com/apps/dota2/images/dota_react/heroes/${hero.rawName}.png')">
                    <div class="hero-badge"><span class="hero-attr-badge ${attrClass}"><i class="fas ${attrIcon}"></i> ${hero.primaryAttr.toUpperCase()}</span></div>
                    <div class="hero-diff-badge"><i class="fas fa-star"></i> ${stars}</div>
                </div>
                <div class="hero-info-modern">
                    <div class="hero-name-modern">${hero.name}</div>
                    <div class="hero-stats-modern">
                        <div class="hero-stat-item"><div class="hero-stat-value">${hero.baseStr}</div><div class="hero-stat-label">СИЛА</div></div>
                        <div class="hero-stat-item"><div class="hero-stat-value">${hero.baseAgi}</div><div class="hero-stat-label">ЛОВКОСТЬ</div></div>
                        <div class="hero-stat-item"><div class="hero-stat-value">${hero.baseInt}</div><div class="hero-stat-label">ИНТЕЛЛЕКТ</div></div>
                    </div>
                    <div class="hero-stats-modern">
                        <div class="hero-stat-item"><div class="hero-stat-value">${hero.baseArmor}</div><div class="hero-stat-label">БРОНЯ</div></div>
                        <div class="hero-stat-item"><div class="hero-stat-value">${hero.moveSpeed}</div><div class="hero-stat-label">СКОРОСТЬ</div></div>
                        <div class="hero-stat-item"><div class="hero-stat-value">${hero.attackType === 'Melee' ? '🖐️' : '🏹'}</div><div class="hero-stat-label">АТАКА</div></div>
                    </div>
                </div>
            </div>`;
        }).join('');
        document.querySelectorAll('.hero-card-modern').forEach(card => {
            card.addEventListener('click', () => alert(`🎮 ${card.dataset.heroName}\nАтрибут: ${card.dataset.heroAttr.toUpperCase()}\nСложность: ${'★'.repeat(parseInt(card.dataset.heroComplexity))}\n\nПолная информация о герое доступна в игре!`));
        });
    }
    
    function updateFilters() { renderHeroes(); }
    function randomHero() {
        const filtered = getFilteredAndSortedHeroes();
        if (filtered.length === 0) return;
        const randomHeroData = filtered[Math.floor(Math.random() * filtered.length)];
        const cards = document.querySelectorAll('.hero-card-modern');
        cards.forEach(card => {
            if (card.dataset.heroName === randomHeroData.name) {
                card.classList.add('hero-highlight');
                card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => card.classList.remove('hero-highlight'), 2000);
                canvasConfetti({ particleCount: 100, spread: 70, origin: { y: 0.6 }, colors: ['#00f4ff', '#c084fc', '#ff2a6d'] });
            }
        });
    }
    
    document.querySelectorAll('.filter-btn').forEach(btn => { btn.addEventListener('click', () => { document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active'); currentAttrFilter = btn.dataset.attr; updateFilters(); }); });
    document.querySelectorAll('.diff-btn').forEach(btn => { btn.addEventListener('click', () => { document.querySelectorAll('.diff-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active'); currentDiffFilter = btn.dataset.diff; updateFilters(); }); });
    document.querySelectorAll('.sort-btn').forEach(btn => { btn.addEventListener('click', () => { document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active'); currentSort = btn.dataset.sort; updateFilters(); }); });
    if (searchInput) searchInput.addEventListener('input', (e) => { currentSearch = e.target.value; updateFilters(); });
    if (clearSearchBtn) clearSearchBtn.addEventListener('click', () => { searchInput.value = ''; currentSearch = ''; updateFilters(); });
    if (randomHeroBtn) randomHeroBtn.addEventListener('click', randomHero);
    
    // Дропдаун
    const profileBtn = document.getElementById('profileBtn');
    const dropdownMenu = document.getElementById('dropdownMenu');
    if (profileBtn && dropdownMenu) {
        profileBtn.addEventListener('click', function(e) { e.stopPropagation(); dropdownMenu.classList.toggle('show'); profileBtn.classList.toggle('active'); });
        document.addEventListener('click', function(e) { if (!profileBtn.contains(e.target) && !dropdownMenu.contains(e.target)) { dropdownMenu.classList.remove('show'); profileBtn.classList.remove('active'); } });
    }
    
    // Скролл
    const header = document.getElementById('mainHeader');
    const scrollBtn = document.getElementById('scrollTop');
    window.addEventListener('scroll', function() { if (window.scrollY > 50) header.classList.add('scrolled'); else header.classList.remove('scrolled'); if (window.scrollY > 500) scrollBtn.classList.add('visible'); else scrollBtn.classList.remove('visible'); });
    scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    
    const savedPage = localStorage.getItem('currentPage');
    if (savedPage && sections[savedPage]) switchPage(savedPage);
    
    setTimeout(() => { canvasConfetti({ particleCount: 80, spread: 60, origin: { y: 0.6 }, colors: ['#00f4ff', '#c084fc', '#ff2a6d'] }); }, 500);
});

    // ========== СБОРКИ - ДАННЫЕ И ЛОГИКА ==========
    const buildsDataPro = [
        { id: 1, name: "MORPHLING", heroKey: "morphling", player: "YATORO", team: "TEAM SPIRIT", role: "carry", roleName: "КЕРРИ", roleIcon: "fa-sword", winrate: "58.7", pickrate: "42.3", mmr: "11,234", 
          items: ["power_treads", "manta", "butterfly", "satanic", "black_king_bar", "skadi"],
          skillOrder: ["Q → W → Q → E → Q → R", "Макс Q → W → E"],
          buildText: "Morphling (Yatoro): Power Treads → Manta Style → Butterfly → Satanic → BKB → Skadi" },
        { id: 2, name: "PUCK", heroKey: "puck", player: "MIRACLE-", team: "NIGMA GALAXY", role: "mid", roleName: "МИД", roleIcon: "fa-magic", winrate: "53.2", pickrate: "35.1", mmr: "12,456",
          items: ["witch_blade", "blink", "octarine_core", "sheepstick", "shivas_guard", "black_king_bar"],
          skillOrder: ["W → Q → W → E → W → R", "Макс W → Q → E"],
          buildText: "Puck (Miracle-): Witch Blade → Blink Dagger → Octarine Core → Scythe of Vyse → Shiva's Guard → BKB" },
        { id: 3, name: "DROW RANGER", heroKey: "drow_ranger", player: "DYRACHYO", team: "BETBOOM", role: "carry", roleName: "КЕРРИ", roleIcon: "fa-bow-arrow", winrate: "54.1", pickrate: "38.4", mmr: "10,987",
          items: ["power_treads", "dragon_lance", "hurricane_pike", "butterfly", "silver_edge", "satanic"],
          skillOrder: ["E → Q → E → W → E → R", "Макс E → Q → W"],
          buildText: "Drow Ranger (dyrachyo): Power Treads → Dragon Lance → Hurricane Pike → Butterfly → Silver Edge → Satanic" },
        { id: 4, name: "INVOKER", heroKey: "invoker", player: "TOPIAS", team: "GG", role: "mid", roleName: "МИД", roleIcon: "fa-magic", winrate: "51.8", pickrate: "28.7", mmr: "13,100",
          items: ["null_talisman", "magic_wand", "travel_boots", "aghanims_shard", "black_king_bar", "refresher"],
          skillOrder: ["Q/W → E → Q/W → E → Q/W → R", "Ульт на 6, 11, 12"],
          buildText: "Invoker (Topias): Null Talisman → Magic Wand → Boots of Travel → Aghanim's Shard → BKB → Refresher Orb" },
        { id: 5, name: "MARS", heroKey: "mars", player: "COLLAPSE", team: "SPIRIT", role: "offlane", roleName: "ОФФЛЕЙН", roleIcon: "fa-shield-haltered", winrate: "52.4", pickrate: "32.1", mmr: "11,890",
          items: ["soul_ring", "phase_boots", "blink", "desolator", "assault", "heart"],
          skillOrder: ["W → Q → W → E → W → R", "Макс W → Q → E"],
          buildText: "Mars (Collapse): Soul Ring → Phase Boots → Blink Dagger → Desolator → Assault Cuirass → Heart" },
        { id: 6, name: "RUBICK", heroKey: "rubick", player: "MIPOSHKA", team: "TUNDRA", role: "support", roleName: "САППОРТ", roleIcon: "fa-hand-peace", winrate: "49.8", pickrate: "25.6", mmr: "10,500",
          items: ["arcane_boots", "blink", "force_staff", "aghanims_shard", "aeon_disk", "octarine_core"],
          skillOrder: ["Q → W → Q → E → Q → R", "Макс Q → W → E"],
          buildText: "Rubick (Miposhka): Arcane Boots → Blink Dagger → Force Staff → Aghanim's Shard → Aeon Disk → Octarine Core" }
    ];

    const itemNamesPro = {
        "power_treads": "Power Treads | +45 скорость, +10 статов", "manta": "Manta Style | +10 статов, иллюзии", "butterfly": "Butterfly | +35 ловкости, уклонение", "satanic": "Satanic | +25 силы, вампиризм", "black_king_bar": "Black King Bar | Магическая иммунность", "skadi": "Eye of Skadi | +22 статы, замедление",
        "witch_blade": "Witch Blade | +40 урона, броня, замедление", "blink": "Blink Dagger | Телепортация на 1200", "octarine_core": "Octarine Core | +500 хп, -25% кд", "sheepstick": "Scythe of Vyse | Превращение в свинью", "shivas_guard": "Shiva's Guard | +15 брони, аура замедления",
        "dragon_lance": "Dragon Lance | +130 дальность атаки", "hurricane_pike": "Hurricane Pike | Отталкивание врага", "silver_edge": "Silver Edge | Невидимость, брейк", "null_talisman": "Null Talisman | +6 инты, +3 брони", "magic_wand": "Magic Wand | Восстановление зарядами", "travel_boots": "Boots of Travel | Телепорт на союзников", "aghanims_shard": "Aghanim's Shard | Улучшение способности", "refresher": "Refresher Orb | Сброс кд способностей",
        "soul_ring": "Soul Ring | +6 силы, жертвует хп за ману", "phase_boots": "Phase Boots | +50 скорости, фаза", "desolator": "Desolator | -6 брони цели", "assault": "Assault Cuirass | +15 брони, аура", "heart": "Heart of Tarrasque | +1000 хп, реген",
        "arcane_boots": "Arcane Boots | +250 маны союзникам", "force_staff": "Force Staff | Толкает цель вперед", "aeon_disk": "Aeon Disk | Спасает от смерти"
    };

    let likesPro = JSON.parse(localStorage.getItem('buildLikesPro')) || {};
    let favsPro = JSON.parse(localStorage.getItem('buildFavsPro')) || {};

    function updateStatsPro() {
        let totalLikes = Object.values(likesPro).reduce((a,b) => a + b, 0);
        let favCount = Object.values(favsPro).filter(v => v === true).length;
        const likesEl = document.getElementById('totalLikesCount');
        const favsEl = document.getElementById('favedCount');
        if (likesEl) likesEl.textContent = totalLikes;
        if (favsEl) favsEl.textContent = favCount;
    }

    function renderBuildsPro() {
        const container = document.getElementById('buildsGrid');
        if (!container) return;
        
        container.innerHTML = buildsDataPro.map(build => {
            const roleClass = `role-${build.role}-pro`;
            const isLiked = likesPro[build.id] || false;
            const isFaved = favsPro[build.id] || false;
            const likeCount = likesPro[build.id] || 0;
            
            const itemsHtml = build.items.map(item => 
                `<img src="https://cdn.cloudflare.steamstatic.com/apps/dota2/images/dota_react/items/${item}.png" 
                      data-item-name="${itemNamesPro[item] || item}">`
            ).join('');
            
            const skillHtml = build.skillOrder.map(skill => `<span class="skill-badge">${skill}</span>`).join('');
            
            return `
                <div class="build-pro-card" data-role="${build.role}" data-build-id="${build.id}">
                    <div class="build-pro-header">
                        <img class="build-pro-hero-img" src="https://cdn.cloudflare.steamstatic.com/apps/dota2/images/dota_react/heroes/${build.heroKey}.png">
                        <div class="build-pro-info">
                            <div class="build-pro-name">${build.name}</div>
                            <div class="build-pro-player"><i class="fas fa-crown"></i> ${build.player} • ${build.team}</div>
                            <span class="build-pro-role ${roleClass}"><i class="fas ${build.roleIcon}"></i> ${build.roleName}</span>
                        </div>
                    </div>
                    <div class="build-pro-items">
                        <div class="items-label-pro"><i class="fas fa-box"></i> КЛЮЧЕВЫЕ ПРЕДМЕТЫ</div>
                        <div class="items-grid-pro">${itemsHtml}</div>
                    </div>
                    <div class="build-pro-skills">
                        <div class="skills-title"><i class="fas fa-code-branch"></i> ПОРЯДОК ПРОКАЧКИ</div>
                        <div class="skill-order">${skillHtml}</div>
                    </div>
                    <div class="build-pro-stats">
                        <div class="build-pro-stat"><div class="build-pro-stat-value">${build.winrate}%</div><div class="build-pro-stat-label">ВИНРЕЙТ</div></div>
                        <div class="build-pro-stat"><div class="build-pro-stat-value">${build.pickrate}%</div><div class="build-pro-stat-label">ПИКРЕЙТ</div></div>
                        <div class="build-pro-stat"><div class="build-pro-stat-value">${build.mmr}</div><div class="build-pro-stat-label">ММР ПРО</div></div>
                    </div>
                    <div class="build-actions">
                        <button class="like-btn ${isLiked ? 'liked' : ''}" data-id="${build.id}">
                            <i class="fas fa-heart"></i> <span class="like-count">${likeCount}</span>
                        </button>
                        <button class="fav-btn ${isFaved ? 'faved' : ''}" data-id="${build.id}">
                            <i class="fas fa-star"></i> ${isFaved ? 'В ИЗБРАННОМ' : 'В ИЗБРАННОЕ'}
                        </button>
                    </div>
                    <div class="copy-build-pro">
                        <button class="copy-btn-pro" onclick="copyBuildProHandler('${build.buildText.replace(/'/g, "\\'")}')">
                            <i class="fas fa-copy"></i> КОПИРОВАТЬ СБОРКУ
                        </button>
                    </div>
                </div>
            `;
        }).join('');
        
        document.querySelectorAll('.like-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const id = parseInt(btn.dataset.id);
                if (!likesPro[id]) likesPro[id] = 0;
                likesPro[id]++;
                btn.classList.add('liked');
                btn.querySelector('.like-count').textContent = likesPro[id];
                localStorage.setItem('buildLikesPro', JSON.stringify(likesPro));
                updateStatsPro();
                canvasConfetti({ particleCount: 40, spread: 50, origin: { y: 0.8 }, colors: ['#ff2a6d', '#ff6b6b'] });
            });
        });
        
        document.querySelectorAll('.fav-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const id = parseInt(btn.dataset.id);
                favsPro[id] = !favsPro[id];
                if (favsPro[id]) {
                    btn.classList.add('faved');
                    btn.innerHTML = '<i class="fas fa-star"></i> В ИЗБРАННОМ';
                    canvasConfetti({ particleCount: 30, spread: 40, origin: { y: 0.8 }, colors: ['#00f4ff', '#c084fc'] });
                } else {
                    btn.classList.remove('faved');
                    btn.innerHTML = '<i class="fas fa-star"></i> В ИЗБРАННОЕ';
                }
                localStorage.setItem('buildFavsPro', JSON.stringify(favsPro));
                updateStatsPro();
            });
        });
        
        updateStatsPro();
    }

    window.copyBuildProHandler = function(text) {
        navigator.clipboard.writeText(text).then(() => {
            canvasConfetti({ particleCount: 100, spread: 70, origin: { y: 0.7 }, colors: ['#00f4ff', '#c084fc', '#ffd700'] });
            alert('✅ Сборка скопирована в буфер обмена!');
        }).catch(() => {
            alert('❌ Не удалось скопировать');
        });
    };

    function initBuildFiltersPro() {
        const filterBtns = document.querySelectorAll('.build-filter-btn');
        const buildCards = document.querySelectorAll('.build-pro-card');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const role = this.dataset.role;
                
                buildCards.forEach(card => {
                    if (role === 'all' || card.dataset.role === role) {
                        card.style.display = '';
                        card.style.animation = 'fadeInUp 0.5s ease forwards';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    function initItemTooltipsPro() {
        let tooltip = null;
        document.addEventListener('mouseover', (e) => {
            const img = e.target.closest('.items-grid-pro img');
            if (img && img.src) {
                if (!tooltip) {
                    tooltip = document.createElement('div');
                    tooltip.className = 'item-tooltip-pro';
                    document.body.appendChild(tooltip);
                }
                const itemName = img.getAttribute('data-item-name') || img.title;
                tooltip.textContent = itemName;
                tooltip.style.left = (e.pageX + 15) + 'px';
                tooltip.style.top = (e.pageY - 30) + 'px';
                tooltip.style.display = 'block';
            } else if (tooltip) {
                tooltip.style.display = 'none';
            }
        });
        document.addEventListener('mousemove', (e) => {
            if (tooltip && tooltip.style.display === 'block') {
                tooltip.style.left = (e.pageX + 15) + 'px';
                tooltip.style.top = (e.pageY - 30) + 'px';
            }
        });
    }

    if (document.getElementById('buildsGrid')) {
        renderBuildsPro();
        setTimeout(() => {
            initBuildFiltersPro();
            initItemTooltipsPro();
        }, 100);
    }
// Анимация цифр
function animateNumbers() {
    const statNumbers = document.querySelectorAll('.stat-cyber-number');
    statNumbers.forEach(el => {
        const target = parseInt(el.dataset.target);
        let current = 0;
        const increment = target / 50;
        const updateNumber = () => {
            current += increment;
            if (current < target) {
                el.textContent = Math.floor(current);
                requestAnimationFrame(updateNumber);
            } else {
                el.textContent = target;
            }
        };
        updateNumber();
    });
}

function scrollToHeroes() {
    const heroesSection = document.getElementById('heroes-page');
    if (heroesSection) {
        heroesSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.querySelector('[data-page="heroes"]').click();
    }
}

function createMatrixEffect() {
    const matrixContainer = document.getElementById('matrixRain');
    if (!matrixContainer) return;
    
    const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';
    const matrixRain = setInterval(() => {
        if (!matrixContainer) {
            clearInterval(matrixRain);
            return;
        }
        const drop = document.createElement('div');
        drop.style.position = 'absolute';
        drop.style.left = Math.random() * 100 + '%';
        drop.style.top = '-20px';
        drop.style.color = `rgba(0, 244, 255, ${Math.random() * 0.5})`;
        drop.style.fontSize = (Math.random() * 20 + 10) + 'px';
        drop.style.fontFamily = 'monospace';
        drop.style.pointerEvents = 'none';
        drop.textContent = chars[Math.floor(Math.random() * chars.length)];
        matrixContainer.appendChild(drop);
        
        let pos = -20;
        const fall = setInterval(() => {
            pos += 5;
            drop.style.top = pos + 'px';
            if (pos > window.innerHeight) {
                clearInterval(fall);
                drop.remove();
            }
        }, 50);
    }, 100);
}

// Добавь вызов анимации в DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        animateNumbers();
        createMatrixEffect();
    }, 1000);
});
// Загрузка аватара для шапки
function loadHeaderAvatar() {
    fetch('get_avatar.php')
        .then(res => res.json())
        .then(data => {
            console.log('Ответ от сервера:', data);
            if (data.avatar) {
                const img = document.querySelector('#headerAvatar img');
                const letter = document.querySelector('#headerAvatarLetter');
                if (img && letter) {
                    img.src = data.avatar + '?t=' + Date.now();
                    img.style.display = 'block';
                    letter.style.display = 'none';
                    console.log('Аватар загружен!');
                }
            } else {
                console.log('Аватар не найден');
            }
        })
        .catch(err => console.log('Ошибка загрузки аватара:', err));
}

// Загружаем аватар при загрузке страницы
document.addEventListener('DOMContentLoaded', loadHeaderAvatar);
</script>

</body>

</html>

</body>
</html>