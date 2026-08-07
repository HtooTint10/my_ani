<?php
// JSON ဖိုင်နှင့် Upload Folder လမ်းကြောင်း သတ်မှတ်ခြင်း
$json_file = 'memories.json';
$upload_dir = 'uploads/';

// Upload Folder မရှိသေးပါက အလိုအလျောက် ဆောက်ပေးခြင်း
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// JSON ဖိုင်မရှိသေးပါက Default Data ဖြင့် အသစ်ဆောက်ပေးခြင်း
if (!file_exists($json_file)) {
    $default_data = [
        [
            "id" => time(),
            "title" => "Where It All Started",
            "date" => "2025-08-08",
            "img" => "https://images.unsplash.com/photo-1518199266791-5375a83190b7?auto=format&fit=crop&w=600&q=80",
            "text" => "တို့နှစ်ယောက်ရဲ့ ပထမဆုံး စတင်တွေ့ဆုံခဲ့ကြတဲ့နေ့လေး။ စကားတွေ အများကြီး ပြောဖြစ်ခဲ့ကြပြီး တကယ်ကို ပျော်ဖို့ကောင်းခဲ့တဲ့ အခိုက်အတန့်လေးပါ။"
        ]
    ];
    file_put_contents($json_file, json_encode($default_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// ---------------------------------------------------------
// BACKEND API LOGIC (AJAX REQUEST များအတွက်)
// ---------------------------------------------------------

// ၁။ Moments Data အားလုံးကို Fetch လုပ်ရန်
if (isset($_GET['action']) && $_GET['action'] === 'fetch_memories') {
    header('Content-Type: application/json');
    if (file_exists($json_file)) {
        echo file_get_contents($json_file);
    } else {
        echo json_encode([]);
    }
    exit;
}

// ၂။ Memory အသစ် Save လုပ်ရန် (Form Submission)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_memory') {
    header('Content-Type: application/json');
    
    $title = trim($_POST['title'] ?? '');
    $date = $_POST['date'] ?? '';
    $text = trim($_POST['text'] ?? '');
    $img_path = '';

    // Image Upload Process
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed_exts)) {
            $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $destination = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $destination)) {
                $img_path = $destination;
            }
        }
    }

    if (empty($title) || empty($text) || empty($img_path)) {
        echo json_encode(['success' => false, 'message' => 'အချက်အလက်များနှင့် ဓာတ်ပုံ အပြည့်အစုံ ဖြည့်စွက်ပေးပါ']);
        exit;
    }

    $current_data = json_decode(file_get_contents($json_file), true) ?? [];
    
    $new_memory = [
        "id" => time(),
        "title" => $title,
        "date" => $date,
        "img" => $img_path,
        "text" => $text
    ];

    array_unshift($current_data, $new_memory);
    file_put_contents($json_file, json_encode($current_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    echo json_encode(['success' => true, 'message' => 'အမှတ်တရအသစ်ကို သိမ်းဆည်းပြီးပါပြီ!']);
    exit;
}

// ၃။ Memory ဖျက်ရန်
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_memory') {
    header('Content-Type: application/json');
    $id = $_POST['id'] ?? null;

    if ($id) {
        $current_data = json_decode(file_get_contents($json_file), true) ?? [];
        $updated_data = [];

        foreach ($current_data as $item) {
            if ($item['id'] == $id) {
                if (!empty($item['img']) && file_exists($item['img']) && strpos($item['img'], 'uploads/') === 0) {
                    unlink($item['img']);
                }
            } else {
                $updated_data[] = $item;
            }
        }

        file_put_contents($json_file, json_encode($updated_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true]);
        exit;
    }

    echo json_encode(['success' => false]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our 1st Anniversary | Forever & Always</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Outfit:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,400&family=Padauk:wght@400;700&family=Caveat:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #ff4d6d;
            --primary-hover: #ff758f;
            --primary-glow: rgba(255, 77, 109, 0.25);
            --gold: #d4a373;
            --bg-bright: #fff0f3;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 182, 193, 0.6);
            --text-dark: #4a2e35;
            --text-muted: #8c5a65;
            --card-shadow: 0 12px 35px rgba(255, 182, 193, 0.35);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', 'Padauk', sans-serif;
            background: linear-gradient(135deg, #fff0f3 0%, #ffccd5 50%, #fff0f3 100%);
            background-attachment: fixed;
            color: var(--text-dark);
            overflow-x: hidden;
            line-height: 1.6;
            padding-bottom: 90px;
        }

        /* BACKGROUND SLIDESHOW STYLES */
        #bgSlideshow {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            z-index: -3;
            pointer-events: none;
            overflow: hidden;
        }

        .bg-slide {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 2s ease-in-out, transform 7s ease-out;
            transform: scale(1);
            filter: blur(2px);
        }

        .bg-slide.active { opacity: 0.35; transform: scale(1.08); }

        #bgOverlay {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: linear-gradient(135deg, rgba(255, 240, 243, 0.75) 0%, rgba(255, 204, 213, 0.65) 50%, rgba(255, 240, 243, 0.75) 100%);
            z-index: -2;
            pointer-events: none;
        }

        #particleCanvas {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            z-index: -1;
            pointer-events: none;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
        }

        .navbar {
            position: sticky;
            top: 20px;
            z-index: 100;
            max-width: 950px;
            margin: 20px auto;
            padding: 10px 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-btn {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--glass-border);
            color: var(--text-dark);
            padding: 8px 18px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-family: inherit;
            font-weight: 600;
        }

        .nav-btn.active, .nav-btn:hover {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 5px 15px var(--primary-glow);
            border-color: var(--primary);
        }

        .page-content { display: none; animation: fadeIn 0.5s ease-in-out; }
        .page-content.active-page { display: block; }

        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .section-header { text-align: center; margin-bottom: 25px; }
        .section-header h2 { font-family: 'Playfair Display', 'Padauk', serif; font-size: 2.2rem; color: var(--text-dark); }
        .section-header p { font-size: 0.95rem; color: var(--text-muted); margin-top: 4px; }

        .hero { text-align: center; padding: 20px 20px 40px 20px; }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            background: linear-gradient(135deg, #ff0054 0%, #ff5400 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            margin-bottom: 10px;
        }
        .hero-subtitle { font-family: 'Dancing Script', cursive; font-size: 2rem; color: #c1121f; margin-bottom: 30px; }

        .envelope-wrapper {
            position: relative;
            cursor: pointer;
            width: 300px; height: 200px;
            background: linear-gradient(145deg, #ff758f, #ff4d6d);
            margin: 40px auto;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 15px 35px rgba(255, 77, 109, 0.35);
            transition: transform 0.3s ease;
        }
        .envelope-wrapper:hover { transform: translateY(-5px); }

        .envelope-lid {
            position: absolute; top: 0; left: 0;
            border-left: 150px solid transparent;
            border-right: 150px solid transparent;
            border-top: 110px solid #e63946;
            transform-origin: top;
            transition: transform 0.5s ease 0.3s;
            z-index: 3;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .envelope-wrapper.open .envelope-lid { transform: rotateX(180deg); transition: transform 0.5s ease; z-index: 1; }

        .envelope-pocket {
            position: absolute; bottom: 0; left: 0;
            border-left: 150px solid #ff5d73;
            border-right: 150px solid #ff5d73;
            border-bottom: 100px solid #ff8fa3;
            border-radius: 0 0 12px 12px;
            z-index: 3;
        }

        .envelope-seal {
            position: absolute; top: 70px; left: 50%;
            transform: translateX(-50%);
            width: 48px; height: 48px;
            background: #ffffff;
            border: 2px solid #ffccd5;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 4;
            transition: opacity 0.3s ease;
        }

        .envelope-wrapper.open .envelope-seal { opacity: 0; pointer-events: none; }

        .letter-paper {
            position: absolute; bottom: 10px; left: 50%;
            transform: translateX(-50%);
            width: 88%; height: 180px;
            background: #ffffff;
            border-radius: 8px;
            padding: 20px;
            transition: all 0.6s ease 0.4s;
            z-index: 2;
            overflow: hidden;
            box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
            display: flex; flex-direction: column; justify-content: space-between;
        }

        .envelope-wrapper.open .letter-paper {
            height: 480px; max-height: 70vh;
            bottom: -260px; width: 200%;
            z-index: 100;
            background: #ffffff;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            border: 1px solid #ffccd5;
            padding: 25px;
            overflow-y: auto;
            display: block;
        }

        .envelope-wrapper.open .letter-paper::-webkit-scrollbar { width: 6px; }
        .envelope-wrapper.open .letter-paper::-webkit-scrollbar-track { background: #fff0f3; border-radius: 10px; }
        .envelope-wrapper.open .letter-paper::-webkit-scrollbar-thumb { background: #ff758f; border-radius: 10px; }
        .envelope-wrapper.open .letter-paper::-webkit-scrollbar-thumb:hover { background: #ff4d6d; }

        .letter-text {
            font-family: 'Dancing Script', 'Padauk', cursive;
            font-size: 1.35rem; color: #2b2d42;
            text-align: left; line-height: 1.8;
            white-space: pre-wrap;
        }

        .close-letter-btn {
            display: none; margin-top: 20px;
            padding: 8px 20px; background-color: #fff0f3;
            color: var(--primary); border: 1px solid var(--glass-border);
            border-radius: 15px; cursor: pointer;
            font-size: 0.9rem; font-weight: 600;
            transition: all 0.2s ease;
            margin-left: auto; margin-right: auto;
        }

        .close-letter-btn:hover { background-color: var(--primary); color: #fff; }
        .envelope-wrapper.open .close-letter-btn { display: block; }

        .modal-overlay {
            position: fixed; top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(255, 240, 243, 0.7);
            backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            z-index: 1000; opacity: 0; pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active { opacity: 1; pointer-events: all; }

        .password-card {
            width: 90%; max-width: 380px;
            padding: 30px; text-align: center;
            position: relative; background: #ffffff;
        }
        .password-card h3 { color: var(--primary); margin-bottom: 10px; font-size: 1.5rem; }

        .pass-input {
            width: 100%; padding: 12px; margin: 15px 0;
            text-align: center; letter-spacing: 4px;
            font-size: 1.2rem; background: #fff0f3;
            border: 1px solid var(--glass-border);
            border-radius: 12px; color: var(--text-dark); outline: none;
        }
        .pass-input:focus { border-color: var(--primary); }
        .error-msg { color: #ff4757; font-size: 0.85rem; margin-top: 5px; display: none; }

        .gallery-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); 
            gap: 25px; padding: 10px;
        }

        .polaroid-card { 
            background: #ffffff; padding: 14px 14px 20px 14px; 
            border-radius: 12px; box-shadow: 0 8px 25px rgba(255, 77, 109, 0.15); 
            transition: all 0.3s ease; position: relative;
            border: 1px solid #ffe6ea; display: flex; flex-direction: column;
        }

        .polaroid-card:nth-child(3n+1) { transform: rotate(-1.5deg); }
        .polaroid-card:nth-child(3n+2) { transform: rotate(1.5deg); }
        .polaroid-card:nth-child(3n) { transform: rotate(-1deg); }

        .polaroid-card:hover { 
            transform: scale(1.03) rotate(0deg) translateY(-5px); 
            z-index: 10; box-shadow: 0 15px 35px rgba(255, 77, 109, 0.25);
        }

        .polaroid-card::before {
            content: ''; position: absolute;
            top: -10px; left: 50%; transform: translateX(-50%);
            width: 80px; height: 22px;
            background: rgba(255, 255, 255, 0.75);
            border: 1px dashed rgba(255, 182, 193, 0.8);
            backdrop-filter: blur(4px); z-index: 2;
        }

        .polaroid-img-wrapper {
            width: 100%; height: 230px;
            overflow: hidden; border-radius: 6px;
            background: #fff0f3; position: relative; flex-shrink: 0;
        }

        .polaroid-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .polaroid-card:hover .polaroid-img-wrapper img { transform: scale(1.05); }

        .polaroid-body {
            text-align: center; margin-top: 12px;
            display: flex; flex-direction: column; align-items: center; flex-grow: 1;
        }

        .polaroid-title { font-family: 'Playfair Display', 'Padauk', serif; color: #2b2d42; font-size: 1.25rem; font-weight: 600; margin-bottom: 2px; }
        .polaroid-date { 
            font-family: 'Caveat', 'Padauk', cursive; color: var(--primary); 
            font-size: 1.15rem; font-weight: 700; display: inline-block;
            background: #fff0f3; padding: 1px 12px; border-radius: 12px;
            margin-bottom: 8px; border: 1px solid #ffccd5;
        }

        .polaroid-text-container { width: 100%; max-height: 120px; overflow-y: auto; padding: 0 5px; margin-bottom: 10px; }
        .polaroid-text { font-family: 'Dancing Script', 'Padauk', cursive; color: #5d4037; font-size: 1.2rem; line-height: 1.6; word-break: break-word; text-align: center; white-space: pre-wrap; }

        .btn-delete-moment {
            margin-top: auto; background: #fff0f3; border: 1px solid #ffccd5; color: #ff4757;
            padding: 4px 12px; border-radius: 10px; cursor: pointer; font-size: 0.78rem;
            transition: all 0.2s ease; font-weight: 600;
        }
        .btn-delete-moment:hover { background: #ff4757; color: #ffffff; }

        .form-card-compact { 
            padding: 22px 25px; max-width: 460px; margin: 0 auto;
            display: flex; flex-direction: column; gap: 12px; 
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(255, 182, 193, 0.3);
            border: 1px solid var(--glass-border); border-radius: 20px;
        }

        .form-card-compact h3 { font-family: 'Playfair Display', serif; color: var(--primary); text-align: center; font-size: 1.35rem; margin-bottom: 5px; }
        .input-group { display: flex; flex-direction: column; gap: 4px; }
        .input-label { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; margin-left: 2px; }

        .input-field { 
            width: 100%; padding: 10px 14px; background: #fff0f3; 
            border: 1px solid var(--glass-border); border-radius: 10px; 
            color: var(--text-dark); font-size: 0.9rem; outline: none; 
            font-family: inherit; transition: all 0.2s ease;
        }
        .input-field:focus { border-color: var(--primary); background: #ffffff; box-shadow: 0 0 0 3px var(--primary-glow); }
        .textarea-field { resize: vertical; min-height: 100px; }

        .btn-primary { 
            background: linear-gradient(135deg, var(--primary), #ff758f); 
            color: #fff; border: none; padding: 10px 20px; border-radius: 18px; 
            cursor: pointer; font-size: 0.95rem; align-self: center; font-weight: 600; 
            box-shadow: 0 4px 12px var(--primary-glow); transition: all 0.3s ease;
            margin-top: 5px; width: 100%;
        }
        .btn-primary:hover { transform: translateY(-1deg); box-shadow: 0 6px 16px var(--primary-glow); }

        .game-status-bar { display: flex; justify-content: center; margin-bottom: 15px; font-weight: 600; font-size: 1.1rem; color: var(--primary); }
        .memory-game-container { max-width: 550px; margin: 0 auto; }

        .memory-game-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; perspective: 1000px; }
        .memory-card-game { height: 80px; position: relative; transform-style: preserve-3d; transition: transform 0.4s ease; cursor: pointer; }
        .memory-card-game.flipped { transform: rotateY(180deg); }

        .card-front, .card-back { 
            position: absolute; width: 100%; height: 100%; backface-visibility: hidden; 
            display: flex; align-items: center; justify-content: center; 
            border-radius: 8px; box-shadow: 0 3px 6px rgba(255, 182, 193, 0.3); overflow: hidden; 
        }

        .card-front { background: linear-gradient(135deg, #ff758f, #ff4d6d); color: #fff; border: 2px solid #ffffff; font-size: 1.3rem; }
        .card-back { background: #ffffff; border: 2px solid var(--primary); transform: rotateY(180deg); padding: 2px; }
        .card-back img { width: 100%; height: 100%; object-fit: cover; border-radius: 5px; }

        /* --------------------------------------------------------- */
        /* BLOCK BLAST GAME STYLES                                  */
        /* --------------------------------------------------------- */
        .block-blast-container { max-width: 420px; margin: 0 auto; text-align: center; padding: 20px; background: #ffffff; }
        .bb-board {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 4px;
            background: #fff0f3;
            padding: 8px;
            border-radius: 12px;
            border: 2px solid #ffccd5;
            margin: 15px auto;
            width: 320px; height: 320px;
        }
        .bb-cell {
            background: #ffffff;
            border-radius: 6px;
            transition: background 0.15s ease;
        }
        .bb-cell.filled {
            background: linear-gradient(135deg, #ff4d6d, #ff758f);
            box-shadow: inset 0 0 5px rgba(0,0,0,0.1);
        }
        .bb-shapes-container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin-top: 15px;
            min-height: 90px;
        }
        .bb-shape-box {
            width: 80px; height: 80px;
            display: flex; justify-content: center; align-items: center;
            cursor: pointer;
            border: 2px dashed #ffccd5;
            border-radius: 10px;
            background: #fff0f3;
            transition: transform 0.2s, border-color 0.2s;
        }
        .bb-shape-box:hover { transform: scale(1.05); border-color: #ff4d6d; }
        .bb-shape-box.selected { border-color: #ff4d6d; background: #ffe6ea; transform: scale(1.08); }
        .bb-mini-grid { display: grid; gap: 2px; }
        .bb-mini-cell { width: 14px; height: 14px; border-radius: 3px; }
        .bb-mini-cell.active { background: #ff4d6d; }

        .romantic-overlay {
            position: fixed; top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(0, 0, 0, 0.45); backdrop-filter: blur(4px);
            display: flex; justify-content: center; align-items: center;
            z-index: 9999; opacity: 0; visibility: hidden;
            transition: all 0.5s ease;
        }
        .romantic-overlay.active { opacity: 1; visibility: visible; }

        .romantic-card {
            background: linear-gradient(135deg, #fff0f3, #ffe4e1);
            padding: 30px; border-radius: 25px; text-align: center;
            box-shadow: 0 15px 35px rgba(219, 112, 147, 0.4);
            border: 2px solid #ffb6c1; transform: scale(0.5);
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-width: 90%; width: 320px;
        }
        .romantic-overlay.active .romantic-card { transform: scale(1); }

        .big-heart-sticker {
            font-size: 80px; animation: heartPulse 1.2s infinite alternate;
            display: inline-block; filter: drop-shadow(0 5px 10px rgba(255, 105, 180, 0.5));
        }

        @keyframes heartPulse {
            0% { transform: scale(1) rotate(-5deg); }
            100% { transform: scale(1.25) rotate(5deg); }
        }

        .win-title { color: #d81b60; font-size: 22px; font-weight: bold; margin: 15px 0 10px; }
        .win-msg { color: #666; font-size: 14px; line-height: 1.5; margin-bottom: 20px; }

        .play-again-btn {
            background: linear-gradient(45deg, #ff69b4, #ff1493);
            color: white; border: none; padding: 10px 25px; border-radius: 20px;
            font-size: 15px; font-weight: bold; cursor: pointer;
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3); transition: transform 0.2s;
        }
        .play-again-btn:hover { transform: scale(1.05); }

        .floating-heart {
            position: fixed; font-size: 24px;
            user-select: none; pointer-events: none; z-index: 10000;
            animation: floatUp 2.5s ease-out forwards;
        }

        @keyframes floatUp {
            0% { opacity: 1; transform: translateY(0) scale(0.8) rotate(0deg); }
            100% { opacity: 0; transform: translateY(-200px) scale(1.5) rotate(360deg); }
        }

        .bucket-list { list-style: none; }
        .bucket-item { display: flex; align-items: center; justify-content: space-between; padding: 12px; border-bottom: 1px solid var(--glass-border); }
        .bucket-item.completed span { text-decoration: line-through; opacity: 0.5; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 600px) {
            .memory-game-grid { grid-template-columns: repeat(4, 1fr); }
            .memory-card-game { height: 75px; }
            .envelope-wrapper.open .letter-paper { width: 140%; bottom: -200px; }
            .gallery-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- BACKGROUND SLIDESHOW CONTAINERS -->
    <div id="bgSlideshow"></div>
    <div id="bgOverlay"></div>

    <canvas id="particleCanvas"></canvas>

    <nav class="glass-card navbar">
        <button class="nav-btn active" onclick="switchPage('home')">🏠 Home</button>
        <button class="nav-btn" onclick="switchPage('gallery')">🖼️ Moments</button>
        <button class="nav-btn" onclick="switchPage('game')">🎮 Photo Match</button>
        <button class="nav-btn" onclick="switchPage('blockblast')">🧩 Block Blast</button>
        <button class="nav-btn" onclick="switchPage('memories')">✍️ Memory Wall</button>
        <button class="nav-btn" onclick="switchPage('bucket')">✨ Bucket List</button>
    </nav>

    <!-- PAGE 1: HOME -->
    <div id="page-home" class="page-content active-page">
        <section class="hero container">
            <h1 class="hero-title">Happy 1st Anniversary</h1>
            <p class="hero-subtitle">Tap the letter to unlock my message ♥</p>
            
            <div class="envelope-wrapper" id="envelope" onclick="openPasswordModal()">
                <div class="envelope-lid"></div>
                <div class="envelope-seal">🔒</div>
                <div class="envelope-pocket"></div>
                <div class="letter-paper">
                    <div class="letter-text" id="typewriterText"></div>
                    <button class="close-letter-btn" onclick="closeLetter(event)">📥 ပြန်သိမ်းမည်</button>
                </div>
            </div>
        </section>
    </div>

    <!-- Password Modal -->
    <div class="modal-overlay" id="passwordModal">
        <div class="glass-card password-card">
            <h3>Enter Secret Code 🔑</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Our Anniversary Date </p>
            <input type="password" id="passInput" class="pass-input" placeholder="••••••••" maxlength="8">
            <div class="error-msg" id="errorMsg">လျှို့ဝှက်နံပါတ် မှားယွင်းနေပါသည်။ </div>
            <button class="btn-primary" onclick="verifyPassword()">Unlock Letter</button>
        </div>
    </div>

    <!-- PAGE 2: MOMENTS -->
    <div id="page-gallery" class="page-content">
        <div class="container">
            <div class="section-header">
                <h2>Captured Moments ✨</h2>
                <p> အမှတ်တရ ပုံရိပ်များနှင့် စာလွှာများ</p>
            </div>
            
            <div class="gallery-grid" id="momentsGrid"></div>
        </div>
    </div>

    <!-- PAGE 3: MINI GAME (PHOTO MATCH) -->
    <div id="page-game" class="page-content">
        <div class="container">
            <div class="glass-card memory-game-container" style="padding: 20px; text-align: center; background: #ffffff;">
                <div class="section-header" style="margin-bottom: 15px;">
                    <h2> Photo Match 📸</h2>
                </div>
                
                <div class="game-status-bar">
                    <div>Matches: <span id="matchScore">0</span> / 10</div>
                </div>

                <div class="memory-game-grid" id="memoryGameGrid"></div>

                <button class="btn-primary" onclick="restartMemoryGame()" style="margin-top: 15px; width: auto; padding: 8px 25px;">Restart Game 🔄</button>
            </div>
        </div>
    </div>

    <!-- PAGE 4: BLOCK BLAST GAME -->
    <div id="page-blockblast" class="page-content">
        <div class="container">
            <div class="glass-card block-blast-container">
                <div class="section-header" style="margin-bottom: 10px;">
                    <h2>Block Blast 🧩</h2>
                    <p>အောက်ပါ အတုံးများကို နှိပ်ပြီး ဘုတ်ပေါ်တွင် ဖြည့်ပါ</p>
                </div>
                
                <div class="game-status-bar">
                    <div>Score: <span id="bbScore">0</span></div>
                </div>

                <div class="bb-board" id="bbBoard"></div>

                <div class="bb-shapes-container" id="bbShapesContainer"></div>

                <button class="btn-primary" onclick="initBlockBlast()" style="margin-top: 15px; width: auto; padding: 8px 25px;">Restart Game 🔄</button>
            </div>
        </div>
    </div>

    <!-- ROMANTIC WIN POPUP OVERLAY -->
    <div class="romantic-overlay" id="romanticOverlay">
        <div class="romantic-card">
            <div class="big-heart-sticker">💖</div>
            <div class="win-title">You Matched Memories!</div>
            <div class="win-msg"> ချစ်ဆုံးတော်နေရောဘယ်နေရာမှာဖြစ်ဖြစ်ကြိုးစားနော်💪✨</div>
            <button class="play-again-btn" onclick="closeRomanticWin()">ပြန်ဆော့မယ် 🔄</button>
        </div>
    </div>

    <!-- PAGE 5: MEMORY WALL -->
    <div id="page-memories" class="page-content">
        <div class="container">
            <div class="section-header">
                <h2>Add Memory ✍️</h2>
            </div>

            <form id="memoryForm" class="form-card-compact" enctype="multipart/form-data">
                <h3>New Memory ✨</h3>
                
                <div class="input-group">
                    <label class="input-label">Title</label>
                    <input type="text" id="memoryTitle" name="title" placeholder="ဥပမာ- ရုပ်ရှင်တူတူကြည့်ခဲ့စဉ်..." class="input-field" required>
                </div>

                <div class="input-group">
                    <label class="input-label">ရက်စွဲ</label>
                    <input type="date" id="memoryDate" name="date" class="input-field">
                </div>

                <div class="input-group">
                    <label class="input-label">ဓာတ်ပုံရွေးချယ်ပါ</label>
                    <input type="file" id="memoryImgFile" name="image" accept="image/*" class="input-field" required>
                </div>

                <div class="input-group">
                    <label class="input-label">အမှတ်တရစာလွှာ </label>
                    <textarea id="memoryText" name="text" placeholder="  အမှတ်တရတွေကို စိတ်ကြိုက် ရေးလို့ရ..." class="input-field textarea-field" required></textarea>
                </div>

                <button type="submit" class="btn-primary" id="saveBtn">Save to Moments ✨</button>
            </form>
        </div>
    </div>

    <!-- PAGE 6: BUCKET LIST -->
    <div id="page-bucket" class="page-content">
        <div class="container">
            <div class="glass-card" style="padding: 25px; background: #ffffff; max-width: 600px; margin: 0 auto;">
                <div class="section-header">
                    <h2>Our Bucket List ✨</h2>
                    <p>နောင်လာမယ့်နှစ်တွေမှာ တူတူလုပ်ဆောင်ချင်တဲ့ အရာများ</p>
                </div>
                <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                    <input type="text" id="bucketInput" placeholder="ဥပမာ- ကမ်းခြေသွားမယ်..." class="input-field">
                    <button class="btn-primary" onclick="addBucketItem()" style="white-space: nowrap; width: auto; margin-top: 0;">Add</button>
                </div>
                <ul class="bucket-list" id="bucketList"></ul>
            </div>
        </div>
    </div>

    <script>
        const apiEndpoint = window.location.pathname;

        // BACKGROUND SLIDESHOW LOGIC
        const bgPhotos = [
            'https://images.unsplash.com/photo-1518199266791-5375a83190b7?auto=format&fit=crop&w=1200&q=80',
            'myfuture/21.jpg',
            'myfuture/22.jpg',
        ];

        function initBgSlideshow() {
            const container = document.getElementById('bgSlideshow');
            if (!container) return;
            container.innerHTML = '';

            bgPhotos.forEach((url, idx) => {
                const slide = document.createElement('div');
                slide.className = `bg-slide ${idx === 0 ? 'active' : ''}`;
                slide.style.backgroundImage = `url('${url}')`;
                container.appendChild(slide);
            });

            let currentSlide = 0;
            setInterval(() => {
                const slides = container.querySelectorAll('.bg-slide');
                if (slides.length <= 1) return;
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }, 5000);
        }

        // 1. PAGE SWITCHING LOGIC
        function switchPage(pageName) {
            document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active-page'));
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));

            const targetPage = document.getElementById(`page-${pageName}`);
            if (targetPage) targetPage.classList.add('active-page');
            
            const activeBtn = Array.from(document.querySelectorAll('.nav-btn')).find(btn => {
                const attr = btn.getAttribute('onclick');
                return attr && attr.includes(pageName);
            });
            if(activeBtn) activeBtn.classList.add('active');

            if (pageName === 'game') {
                restartMemoryGame();
            } else if (pageName === 'blockblast') {
                initBlockBlast();
            }
        }

        // 2. ENVELOPE & PASSWORD LOGIC
        let isOpened = false;
        let typewriterTimeout;
        const letterContent = `Happy 1st year Anniversaryပါချစ်ဆုံးလေးရေ
ကိုတို့ဖြတ်သန်းခဲ့တယ့်ဒီတစ်နှစ်တာကာလပတ်လူံးမှာမပျော်တာဝမ်းနည်းတာရှိခဲ့ရင်တောင်းပန်ပါတယ်နော် မတူညီတယ့်ဘဝနှစ်ခုကိုပေါင်းစည်းဖို့ကြိုးစားကြတာပဲ ခက်ခဲမယ် ပင်ပန်းမယ် ညှိယူရမယ် ဒါတွေကျော်ဖြတ်ရမှာပဲ တစ်နှစ်ဆိုတာကြီးကပြည့်ခဲ့ပီး နောက်နှစ်တွေနှစ်တွေအများကြီးတူတူကျော်ဖြတ်ကြမယ်နော် ကိုကချစ်ဘာပဲဖြစ်ဖြစ်ချစ်ဘေးနားရပ်တည်ပေးမှာမလို့ စိတ်ဓာတ်မကျနဲ့နော်တစ်ခုခုဆို ပျော်အောင်နေ တစ်ယောက်တည်းမနေနဲ့အရမ်းဝမ်းနည်းနေရင် ကိုကိုရှိတာမို့ရင်ခွင်ထဲပြေးဝင်လာခဲ့ပါ ဘာမှမကြောက်ပါနဲ့ ချစ်နဲ့ကိုကိုကအကွာအဝေးသာခြားနေတာပါ ချစ်ဘေးနားကိုကိုအမြဲရှိတယ် နောက်နှစ်တွေနှစ်တွေအများကြီး အဖိုးကြီးအဖွားကြီးဖြစ်တယ့်အထိ(until I die) ရှိနေမှာ ချစ်တာကတော့တော်တော်ကြီးကိုချစ်တာမလို့စာနဲ့ဖော်ပြဖို့မဖြစ်နိုင်လောက်ဘူးပေါ့သွားလိမ့်မယ် ချစ်ကအနားမှာရှိနေပေးမယ်မလား ကိုကိုသက်သေပြနိုင်ဖို့အတွက် အာဘွားနော် တစ်နှစ်ပြည့်ကစပီးပျော်ပျော်ရွှင်ရွှင်ဖြတ်သန်းသွားပါနော် နောက်ပိုင်းကျော်ဖြတ်ရမယ့်MET YETတိုင်းအမှတ်ကောင်းပါစေနော် ကြိုးလည်းကြိုးစားပါနော်အာဘွား ချစ်တာကတော့သက်သေပြမှာမလို့ဆက်စောင့်ကြည့်ဖို့မျှော်လင့်ပါတယ်နော် အများကြီးချစ်တယ်ချစ်ဆုံး`;

        function openPasswordModal() {
            if (!isOpened) {
                document.getElementById('passwordModal').classList.add('active');
                document.getElementById('passInput').focus();
            }
        }

        function verifyPassword() {
            const inputVal = document.getElementById('passInput').value;
            const errorMsg = document.getElementById('errorMsg');

            if (inputVal === "882025") {
                document.getElementById('passwordModal').classList.remove('active');
                isOpened = true;
                const env = document.getElementById('envelope');
                env.classList.add('open');
                setTimeout(startTypewriter, 800);
            } else {
                errorMsg.style.display = 'block';
            }
        }

        function startTypewriter() {
            let i = 0;
            const speed = 50;
            const container = document.getElementById('typewriterText');
            container.innerHTML = "";

            function type() {
                if (i < letterContent.length) {
                    container.innerHTML += letterContent.charAt(i);
                    i++;
                    typewriterTimeout = setTimeout(type, speed);
                }
            }
            type();
        }

        function closeLetter(e) {
            e.stopPropagation();
            const env = document.getElementById('envelope');
            env.classList.remove('open');
            isOpened = false;

            clearTimeout(typewriterTimeout);
            document.getElementById('typewriterText').innerHTML = "";
            document.getElementById('passInput').value = "";
            document.getElementById('errorMsg').style.display = 'none';
        }

        document.getElementById('passwordModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });

        // 3. BACKGROUND PARTICLES
        const canvas = document.getElementById('particleCanvas');
        const ctx = canvas.getContext('2d');
        let particles = [];

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        class Particle {
            constructor(x, y) {
                this.x = x || Math.random() * canvas.width;
                this.y = y || Math.random() * canvas.height + canvas.height;
                this.size = Math.random() * 10 + 5;
                this.speedY = Math.random() * 1.2 + 0.4;
                this.speedX = (Math.random() - 0.5) * 0.6;
                this.opacity = Math.random() * 0.5 + 0.3;
                this.color = `hsl(${Math.random() * 20 + 340}, 100%, 75%)`;
            }

            drawHeart() {
                ctx.save();
                ctx.translate(this.x, this.y);
                ctx.beginPath();
                ctx.fillStyle = this.color;
                ctx.globalAlpha = this.opacity;

                const topCurveHeight = this.size * 0.3;
                ctx.moveTo(0, topCurveHeight);
                ctx.bezierCurveTo(0, 0, -this.size / 2, 0, -this.size / 2, topCurveHeight);
                ctx.bezierCurveTo(-this.size / 2, (this.size + topCurveHeight) / 2, 0, this.size, 0, this.size);
                ctx.bezierCurveTo(0, this.size, this.size / 2, (this.size + topCurveHeight) / 2, this.size / 2, topCurveHeight);
                ctx.bezierCurveTo(this.size / 2, 0, 0, 0, 0, topCurveHeight);
                
                ctx.closePath();
                ctx.fill();
                ctx.restore();
            }

            update() {
                this.y -= this.speedY;
                this.x += this.speedX;
                if (this.y < -20) {
                    this.y = canvas.height + 20;
                    this.x = Math.random() * canvas.width;
                }
            }
        }

        function initParticles() {
            particles = [];
            for (let i = 0; i < 30; i++) {
                particles.push(new Particle());
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.drawHeart();
            });
            requestAnimationFrame(animateParticles);
        }

        // 4. MINI GAME LOGIC (PHOTO MATCH)
        const images = [
            'myfuture/11.jpg', 'myfuture/12.jpg', 'myfuture/13.jpg', 
            'myfuture/14.jpg', 'myfuture/15.jpg', 'myfuture/16.jpg', 
            'myfuture/17.jpg', 'myfuture/18.jpg', 'myfuture/19.jpg', 'myfuture/20.jpg'
        ];

        let gameCards = [];
        let hasFlippedCard = false;
        let lockBoard = false;
        let firstCard, secondCard;
        let matchesFound = 0;

        function restartMemoryGame() {
            const grid = document.getElementById('memoryGameGrid');
            grid.innerHTML = '';
            matchesFound = 0;
            document.getElementById('matchScore').innerText = '0';

            gameCards = [...images, ...images];
            gameCards.sort(() => Math.random() - 0.5);

            gameCards.forEach((imgUrl) => {
                const card = document.createElement('div');
                card.classList.add('memory-card-game');
                card.dataset.image = imgUrl;

                card.innerHTML = `
                    <div class="card-front">♥</div>
                    <div class="card-back"><img src="${imgUrl}" alt="Memory Photo"></div>
                `;

                card.addEventListener('click', flipCard);
                grid.appendChild(card);
            });

            hasFlippedCard = false;
            lockBoard = false;
            firstCard = null;
            secondCard = null;
        }

        function flipCard() {
            if (lockBoard) return;
            if (this === firstCard) return;

            this.classList.add('flipped');

            if (!hasFlippedCard) {
                hasFlippedCard = true;
                firstCard = this;
                return;
            }

            secondCard = this;
            checkForMatch();
        }

        function checkForMatch() {
            let isMatch = firstCard.dataset.image === secondCard.dataset.image;
            isMatch ? disableCards() : unflipCards();
        }

        function disableCards() {
            firstCard.removeEventListener('click', flipCard);
            secondCard.removeEventListener('click', flipCard);
            matchesFound++;
            document.getElementById('matchScore').innerText = matchesFound;

            resetBoard();

            if (matchesFound === images.length) {
                setTimeout(showRomanticWin, 400);
            }
        }

        function unflipCards() {
            lockBoard = true;
            setTimeout(() => {
                firstCard.classList.remove('flipped');
                secondCard.classList.remove('flipped');
                resetBoard();
            }, 1000);
        }

        function resetBoard() {
            [hasFlippedCard, lockBoard] = [false, false];
            [firstCard, secondCard] = [null, null];
        }

        function showRomanticWin() {
            const overlay = document.getElementById('romanticOverlay');
            overlay.classList.add('active');

            const heartIcons = ['💖', '💕', '💗', '💓', '🌸', '✨', '👩‍❤️‍👨'];
            
            for (let i = 0; i < 35; i++) {
                setTimeout(() => {
                    const heart = document.createElement('div');
                    heart.classList.add('floating-heart');
                    heart.innerHTML = heartIcons[Math.floor(Math.random() * heartIcons.length)];
                    
                    heart.style.left = (Math.random() * 80 + 10) + 'vw';
                    heart.style.top = (Math.random() * 50 + 40) + 'vh';
                    
                    document.body.appendChild(heart);

                    setTimeout(() => {
                        heart.remove();
                    }, 2500);
                }, i * 80);
            }
        }

        function closeRomanticWin() {
            const overlay = document.getElementById('romanticOverlay');
            overlay.classList.remove('active');
            restartMemoryGame();
        }

        // ---------------------------------------------------------
        // 5. BLOCK BLAST GAME LOGIC
        // ---------------------------------------------------------
        const BB_SIZE = 8;
        let bbBoardData = Array(BB_SIZE).fill(null).map(() => Array(BB_SIZE).fill(0));
        let bbScore = 0;
        let selectedShape = null;
        let selectedShapeIdx = null;
        let currentShapes = [];

        const BB_SHAPES = [
            [[1]],
            [[1, 1]],
            [[1], [1]],
            [[1, 1, 1]],
            [[1], [1], [1]],
            [[1, 1], [1, 1]],
            [[1, 1, 1], [0, 1, 0]],
            [[1, 0], [1, 0], [1, 1]],
            [[1, 1, 1, 1]]
        ];

        function initBlockBlast() {
            bbBoardData = Array(BB_SIZE).fill(null).map(() => Array(BB_SIZE).fill(0));
            bbScore = 0;
            selectedShape = null;
            selectedShapeIdx = null;
            document.getElementById('bbScore').innerText = '0';
            renderBBBoard();
            generateBBPool();
        }

        function renderBBBoard() {
            const boardEl = document.getElementById('bbBoard');
            boardEl.innerHTML = '';
            for (let r = 0; r < BB_SIZE; r++) {
                for (let c = 0; c < BB_SIZE; c++) {
                    const cell = document.createElement('div');
                    cell.className = 'bb-cell' + (bbBoardData[r][c] ? ' filled' : '');
                    cell.dataset.r = r;
                    cell.dataset.c = c;
                    cell.addEventListener('click', () => placeBBShape(r, c));
                    boardEl.appendChild(cell);
                }
            }
        }

        function generateBBPool() {
            const container = document.getElementById('bbShapesContainer');
            container.innerHTML = '';
            currentShapes = [];

            for (let i = 0; i < 3; i++) {
                const randomShape = BB_SHAPES[Math.floor(Math.random() * BB_SHAPES.length)];
                currentShapes.push(randomShape);

                const box = document.createElement('div');
                box.className = 'bb-shape-box';
                box.dataset.idx = i;

                const rows = randomShape.length;
                const cols = randomShape[0].length;
                
                const miniGrid = document.createElement('div');
                miniGrid.className = 'bb-mini-grid';
                miniGrid.style.gridTemplateColumns = `repeat(${cols}, 1fr)`;

                for (let r = 0; r < rows; r++) {
                    for (let c = 0; c < cols; c++) {
                        const miniCell = document.createElement('div');
                        miniCell.className = 'bb-mini-cell' + (randomShape[r][c] ? ' active' : '');
                        miniGrid.appendChild(miniCell);
                    }
                }

                box.appendChild(miniGrid);
                box.addEventListener('click', () => selectBBShape(i, box));
                container.appendChild(box);
            }
        }

        function selectBBShape(idx, boxEl) {
            if (!currentShapes[idx]) return;
            document.querySelectorAll('.bb-shape-box').forEach(b => b.classList.remove('selected'));
            selectedShape = currentShapes[idx];
            selectedShapeIdx = idx;
            boxEl.classList.add('selected');
        }

        function canPlaceBBShape(shape, startR, startC) {
            for (let r = 0; r < shape.length; r++) {
                for (let c = 0; c < shape[r].length; c++) {
                    if (shape[r][c] === 1) {
                        const targetR = startR + r;
                        const targetC = startC + c;
                        if (targetR >= BB_SIZE || targetC >= BB_SIZE || bbBoardData[targetR][targetC] === 1) {
                            return false;
                        }
                    }
                }
            }
            return true;
        }

        function placeBBShape(startR, startC) {
            if (!selectedShape) return;

            if (canPlaceBBShape(selectedShape, startR, startC)) {
                let placedCells = 0;
                for (let r = 0; r < selectedShape.length; r++) {
                    for (let c = 0; c < selectedShape[r].length; c++) {
                        if (selectedShape[r][c] === 1) {
                            bbBoardData[startR + r][startC + c] = 1;
                            placedCells++;
                        }
                    }
                }

                bbScore += placedCells * 10;
                currentShapes[selectedShapeIdx] = null;

                const shapeBoxes = document.querySelectorAll('.bb-shape-box');
                if (shapeBoxes[selectedShapeIdx]) {
                    shapeBoxes[selectedShapeIdx].innerHTML = '';
                    shapeBoxes[selectedShapeIdx].classList.remove('selected');
                }

                selectedShape = null;
                selectedShapeIdx = null;

                checkAndClearBBLines();
                renderBBBoard();

                if (currentShapes.every(s => s === null)) {
                    generateBBPool();
                }
            }
        }

        function checkAndClearBBLines() {
            let rowsToClear = [];
            let colsToClear = [];

            for (let r = 0; r < BB_SIZE; r++) {
                if (bbBoardData[r].every(val => val === 1)) {
                    rowsToClear.push(r);
                }
            }

            for (let c = 0; c < BB_SIZE; c++) {
                let full = true;
                for (let r = 0; r < BB_SIZE; r++) {
                    if (bbBoardData[r][c] !== 1) {
                        full = false;
                        break;
                    }
                }
                if (full) colsToClear.push(c);
            }

            let clearedLines = rowsToClear.length + colsToClear.length;
            if (clearedLines > 0) {
                rowsToClear.forEach(r => {
                    for (let c = 0; c < BB_SIZE; c++) bbBoardData[r][c] = 0;
                });
                colsToClear.forEach(c => {
                    for (let r = 0; r < BB_SIZE; r++) bbBoardData[r][c] = 0;
                });

                bbScore += clearedLines * 100;
            }

            document.getElementById('bbScore').innerText = bbScore;
        }

        // 6. FETCH AND RENDER MOMENTS FROM PHP / JSON
        function fetchMoments() {
            fetch(`${apiEndpoint}?action=fetch_memories`)
                .then(response => response.json())
                .then(data => renderMoments(data))
                .catch(err => console.error('Error fetching memories:', err));
        }

        function renderMoments(memories) {
            const momentsGrid = document.getElementById('momentsGrid');
            momentsGrid.innerHTML = '';

            if (!memories || memories.length === 0) {
                momentsGrid.innerHTML = `<p style="text-align:center; grid-column: 1/-1; color: var(--text-muted); font-size: 1rem;">အမှတ်တရများ မရှိသေးပါ။ Memory Wall တွင် ပုံနှင့် စာများ စတင်သိမ်းဆည်းပါ ♥</p>`;
                return;
            }

            memories.forEach((item) => {
                momentsGrid.innerHTML += `
                    <div class="polaroid-card">
                        <div class="polaroid-img-wrapper">
                            <img src="${item.img}" alt="${item.title}">
                        </div>
                        <div class="polaroid-body">
                            <div class="polaroid-title">${item.title}</div>
                            <div class="polaroid-date">🗓️ ${item.date || 'Forever'}</div>
                            
                            <div class="polaroid-text-container">
                                <div class="polaroid-text">"${item.text}"</div>
                            </div>

                            <button class="btn-delete-moment" onclick="deleteMemory(${item.id})">🗑️ ဖျက်မည်</button>
                        </div>
                    </div>
                `;
            });
        }

        // Save Memory via AJAX Request
        document.getElementById('memoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'save_memory');

            fetch(apiEndpoint, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    alert(data.message);
                    this.reset();
                    fetchMoments();
                    switchPage('gallery');
                } else {
                    alert(data.message || 'သိမ်းဆည်းရာတွင် အမှားအယွင်းရှိနေပါသည်။');
                }
            })
            .catch(err => {
                alert('Server သို့ ချိတ်ဆက်၍ မရပါ။');
                console.error(err);
            });
        });

        function deleteMemory(id) {
            if (confirm('ဒီအမှတ်တရလေးကို Moments ထဲမှ ဖျက်ပစ်ဖို့ သေချာပါသလား?')) {
                const formData = new FormData();
                formData.append('action', 'delete_memory');
                formData.append('id', id);

                fetch(apiEndpoint, {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        fetchMoments();
                    }
                });
            }
        }

        // 7. BUCKET LIST LOGIC (Local Storage)
        let bucketList = JSON.parse(localStorage.getItem('our_bucket_list')) || [
            { text: "တူတူ ခရီးသွားမယ်", done: false }
        ];

        function renderBucketList() {
            const list = document.getElementById('bucketList');
            list.innerHTML = '';

            bucketList.forEach((item, index) => {
                list.innerHTML += `
                    <li class="bucket-item ${item.done ? 'completed' : ''}">
                        <span onclick="toggleBucket(${index})" style="cursor:pointer;">
                            ${item.done ? '✅' : '⭕'} ${item.text}
                        </span>
                        <button class="btn-action delete" onclick="deleteBucket(${index})" style="background:none; border:none; color:#ff4757; cursor:pointer;">✕</button>
                    </li>
                `;
            });
        }

        function addBucketItem() {
            const input = document.getElementById('bucketInput');
            const text = input.value.trim();
            if (text) {
                bucketList.push({ text, done: false });
                localStorage.setItem('our_bucket_list', JSON.stringify(bucketList));
                input.value = '';
                renderBucketList();
            }
        }

        function toggleBucket(index) {
            bucketList[index].done = !bucketList[index].done;
            localStorage.setItem('our_bucket_list', JSON.stringify(bucketList));
            renderBucketList();
        }

        function deleteBucket(index) {
            bucketList.splice(index, 1);
            localStorage.setItem('our_bucket_list', JSON.stringify(bucketList));
            renderBucketList();
        }

        // Initial Calls
        initBgSlideshow();
        initParticles();
        animateParticles();
        fetchMoments();
        renderBucketList();
    </script>
</body>
</html>