<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kekeruhan Air Hidroponik</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1)),
                linear-gradient(to bottom, #0a4d3c 0%, #1a5f4f 30%, #2a7a65 60%, #3d9970 100%);
            position: relative;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(74, 222, 128, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(16, 185, 129, 0.08) 0%, transparent 40%);
            animation: floatingBg 20s ease-in-out infinite;
        }

        @keyframes floatingBg {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.1); }
        }

        /* Dekorasi daun mengambang */
        body::after {
            content: '🌿';
            position: absolute;
            font-size: 3em;
            opacity: 0.1;
            animation: floatLeaf 15s linear infinite;
            top: -50px;
            left: 10%;
        }

        @keyframes floatLeaf {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(100vh) rotate(360deg); }
        }

        .container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            padding: 30px;
            max-width: 1400px;
            width: 95%;
            box-shadow: 0 30px 80px rgba(0, 100, 80, 0.3);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1;
            border: 2px solid rgba(74, 222, 128, 0.2);
        }

        h1 {
            text-align: center;
            background: linear-gradient(135deg, #059669, #10b981, #34d399);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 25px;
            font-size: 2em;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(16, 185, 129, 0.1);
        }

        .main-content {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        @media (max-width: 1200px) {
            .main-content {
                grid-template-columns: 350px 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 992px) {
            .main-content {
                grid-template-columns: 300px 1fr;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }

        /* Visualisasi Air */
        .water-visual {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border-radius: 20px;
            padding: 25px 20px;
            position: relative;
            overflow: hidden;
            border: 2px solid rgba(16, 185, 129, 0.3);
            height: 100%;
        }

        .water-visual::before {
            content: '🌱';
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.8em;
            opacity: 0.3;
        }

        .water-container {
            width: 180px;
            height: 280px;
            background: rgba(255, 255, 255, 0.5);
            border: 3px solid #059669;
            border-radius: 15px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.2);
        }

        .water-level {
            position: absolute;
            bottom: 0;
            width: 100%;
            background: linear-gradient(180deg, #4fc3f7, #0288d1);
            transition: all 0.8s ease;
            border-radius: 0 0 12px 12px;
        }

        .water-level.active {
            animation: waterRise 2s ease-out forwards, waterGlow 2s infinite;
        }

        @keyframes waterRise {
            from { height: 0%; }
            to { height: 85%; }
        }

        @keyframes waterGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(3, 169, 244, 0.5); }
            50% { box-shadow: 0 0 40px rgba(3, 169, 244, 0.8), 0 0 60px rgba(3, 169, 244, 0.6); }
        }

        .water-waves {
            position: absolute;
            top: 0;
            left: 0;
            width: 200%;
            height: 100%;
            background: linear-gradient(90deg,
                transparent,
                rgba(255,255,255,0.3) 50%,
                transparent);
            animation: wave 3s linear infinite;
        }

        @keyframes wave {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0); }
        }

        .sensor-icon {
            margin-top: 15px;
            font-size: 1em;
            color: #065f46;
            font-weight: 600;
        }

        /* Cards Data */
        .cards {
            display: flex;
            flex-direction: column;
            gap: 15px;
            height: 100%;
        }

        .card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 20px 25px;
            text-align: center;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s ease;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-label {
            font-size: 1em;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .card-value {
            font-size: 3em;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            line-height: 1;
        }

        .card-status {
            font-size: 1.5em;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            line-height: 1.2;
        }

        .status-clean {
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }
        .status-turbid {
            background: linear-gradient(135deg, #f2994a, #f2c94c);
        }
        .status-dirty {
            background: linear-gradient(135deg, #eb3349, #f45c43);
        }

        /* CATATAN / INTRUSI */
        .intrusion {
            padding: 20px 25px;
            border-radius: 20px;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            color: #2c3e50;
            font-size: 0.95em;
            line-height: 1.7;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 5px solid #10b981;
            margin-bottom: 20px;
        }

        .intrusion b {
            color: #065f46;
            font-size: 1.1em;
        }

        /* Sensor LED Indicators */
        .sensor-indicators {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #1f2937, #374151);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .sensor-led {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .led-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #2d3748;
            border: 4px solid #1a202c;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.5);
        }

        .led-circle::before {
            content: '';
            position: absolute;
            top: 15%;
            left: 15%;
            width: 30%;
            height: 30%;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .led-circle.active::before {
            opacity: 1;
        }

        /* LED Hijau - Air Bersih */
        .led-green.active {
            background: radial-gradient(circle, #4ade80, #22c55e);
            box-shadow:
                0 0 20px #22c55e,
                0 0 40px #22c55e,
                0 0 60px #22c55e,
                inset 0 2px 10px rgba(0,0,0,0.3);
            animation: pulseGreen 1.5s infinite;
        }

        @keyframes pulseGreen {
            0%, 100% { box-shadow: 0 0 20px #22c55e, 0 0 40px #22c55e, 0 0 60px #22c55e; }
            50% { box-shadow: 0 0 30px #22c55e, 0 0 60px #22c55e, 0 0 80px #22c55e; }
        }

        /* LED Kuning - Air Keruh */
        .led-yellow.active {
            background: radial-gradient(circle, #fbbf24, #f59e0b);
            box-shadow:
                0 0 20px #f59e0b,
                0 0 40px #f59e0b,
                0 0 60px #f59e0b,
                inset 0 2px 10px rgba(0,0,0,0.3);
            animation: pulseYellow 1.5s infinite;
        }

        @keyframes pulseYellow {
            0%, 100% { box-shadow: 0 0 20px #f59e0b, 0 0 40px #f59e0b, 0 0 60px #f59e0b; }
            50% { box-shadow: 0 0 30px #f59e0b, 0 0 60px #f59e0b, 0 0 80px #f59e0b; }
        }

        /* LED Merah - Air Kotor */
        .led-red.active {
            background: radial-gradient(circle, #f87171, #ef4444);
            box-shadow:
                0 0 20px #ef4444,
                0 0 40px #ef4444,
                0 0 60px #ef4444,
                inset 0 2px 10px rgba(0,0,0,0.3);
            animation: pulseRed 1.5s infinite;
        }

        @keyframes pulseRed {
            0%, 100% { box-shadow: 0 0 20px #ef4444, 0 0 40px #ef4444, 0 0 60px #ef4444; }
            50% { box-shadow: 0 0 30px #ef4444, 0 0 60px #ef4444, 0 0 80px #ef4444; }
        }

        .led-label {
            color: #fff;
            font-weight: 600;
            font-size: 1em;
            text-align: center;
        }

        @media (max-width: 768px) {
            .sensor-indicators {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <h1>🌊 MONITORING KEKERUHAN AIR HIDROPONIK</h1>

    <div class="main-content">
        <!-- Visualisasi Air -->
        <div class="water-visual">
            <div class="water-container">
                <div class="water-level" id="waterLevel">
                    <div class="water-waves"></div>
                </div>
            </div>
            <div class="sensor-icon">💧 Sensor Aktif</div>
        </div>

        <!-- Cards Data -->
        <div class="cards">
            <div class="card">
                <div class="card-label">Nilai NTU</div>
                <div class="card-value" id="ntuValue">0</div>
            </div>

            <div class="card" id="statusCard">
                <div class="card-label">Status Air</div>
                <div class="card-status" id="statusAir">Menunggu data...</div>
            </div>
        </div>
    </div>

    <!-- CATATAN INTRUSI OTOMATIS -->
    <div class="intrusion" id="intrusionNote">
        Catatan sistem akan ditampilkan di sini.
    </div>

    <!-- SENSOR LED INDICATORS -->
    <div class="sensor-indicators">
        <div class="sensor-led">
            <div class="led-circle led-green" id="ledGreen"></div>
            <div class="led-label">🟢 Air Bersih<br>(≤5 NTU)</div>
        </div>

        <div class="sensor-led">
            <div class="led-circle led-yellow" id="ledYellow"></div>
            <div class="led-label">🟡 Air Keruh<br>(6-25 NTU)</div>
        </div>

        <div class="sensor-led">
            <div class="led-circle led-red" id="ledRed"></div>
            <div class="led-label">🔴 Air Kotor<br>(>25 NTU)</div>
        </div>
    </div>
</div>

<script>
    /*
     ==============================
     SIMULASI DATA SENSOR
     GANTI DARI SENSOR IoT / API / ARDUINO
     ==============================
    */
    let ntu = 8; // ubah nilai untuk pengujian

    const ntuValue = document.getElementById("ntuValue");
    const statusAir = document.getElementById("statusAir");
    const statusCard = document.getElementById("statusCard");
    const intrusionNote = document.getElementById("intrusionNote");
    const waterLevel = document.getElementById("waterLevel");

    // LED Elements
    const ledGreen = document.getElementById("ledGreen");
    const ledYellow = document.getElementById("ledYellow");
    const ledRed = document.getElementById("ledRed");

    // Animasi air muncul
    setTimeout(() => {
        waterLevel.classList.add('active');
    }, 300);

    // Reset semua LED
    function resetLEDs() {
        ledGreen.classList.remove('active');
        ledYellow.classList.remove('active');
        ledRed.classList.remove('active');
    }

    ntuValue.innerText = ntu;

    // Logika LED berdasarkan NTU
    resetLEDs();

    if (ntu <= 5) {
        // LED HIJAU MENYALA
        ledGreen.classList.add('active');

        statusAir.innerText = "Bersih (Baik)";
        statusCard.className = "card status-clean";

        intrusionNote.innerHTML = `
            ✅ <b>Air cocok untuk hidroponik</b><br>
            Air terdeteksi memiliki tingkat kekeruhan rendah (${ntu} NTU),
            sehingga nutrisi dapat larut dengan baik dan mudah diserap
            oleh akar tanaman hidroponik.
        `;
    }
    else if (ntu <= 25) {
        // LED KUNING MENYALA
        ledYellow.classList.add('active');

        statusAir.innerText = "Keruh";
        statusCard.className = "card status-turbid";

        intrusionNote.innerHTML = `
            ⚠️ <b>Air kurang cocok untuk hidroponik</b><br>
            Air terdeteksi keruh (${ntu} NTU) karena adanya partikel
            tersuspensi yang dapat menghambat penyerapan nutrisi
            serta mengganggu pertumbuhan akar tanaman.
        `;
    }
    else {
        // LED MERAH MENYALA
        ledRed.classList.add('active');

        statusAir.innerText = "Kotor";
        statusCard.className = "card status-dirty";

        intrusionNote.innerHTML = `
            ❌ <b>Air tidak cocok untuk hidroponik</b><br>
            Air memiliki tingkat kekeruhan tinggi (${ntu} NTU)
            yang menandakan banyaknya kotoran atau endapan.
            Kondisi ini berisiko menyebabkan pembusukan akar
            dan menurunkan kualitas pertumbuhan tanaman hidroponik.
        `;
    }

</script>

</body>
</html>
