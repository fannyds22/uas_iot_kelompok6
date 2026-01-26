<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitoring Kekeruhan Air Hidroponik</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(to bottom, #ccefff, #d9ffd9);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.container {
  max-width: 960px;
  width: 95%;
  background: rgba(255,255,255,0.85);
  border-radius: 20px;
  padding: 20px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.title {
  text-align: center;
  font-size: 2rem;
  font-weight: bold;
  color: #003366;
  margin-bottom: 30px;
}

.cards {
  display: flex;
  justify-content: space-around;
  gap: 20px;
  flex-wrap: wrap;
}

.glass-card {
  flex: 1;
  min-width: 150px;
  border-radius: 15px;
  text-align: center;
  padding: 20px;
  color: white;
  transition: all 0.3s ease;
}

.status-text {
  font-size: 1.5rem;
  font-weight: bold;
}

.alert-text {
  text-align: center;
  font-size: 1.2rem;
  font-weight: bold;
  margin-top: 20px;
  color: red;
}

.water-container {
  width: 120px;
  height: 150px;
  margin: 0 auto 20px auto;
  position: relative;
}

.water-level {
  position: absolute;
  bottom: 0;
  width: 100%;
  height: 75%;
  overflow: hidden;
}

.wave, .wave2 {
  position: absolute;
  bottom: 0;
  width: 200%;
  height: 100%;
  border-radius: 40%;
  background: rgba(0,180,219,0.5);
}

.wave {
  animation: waveMove 4s linear infinite;
}

.wave2 {
  background: rgba(0,131,176,0.6);
  animation: waveMoveReverse 6s linear infinite;
}

@keyframes waveMove {
  0% { transform: translateX(0) translateY(0);}
  50% { transform: translateX(-25%) translateY(-5px);}
  100% { transform: translateX(0) translateY(0);}
}

@keyframes waveMoveReverse {
  0% { transform: translateX(-25%) translateY(0);}
  50% { transform: translateX(0) translateY(5px);}
  100% { transform: translateX(-25%) translateY(0);}
}

/* ikon air glow */
.lamp-container {
  display: flex;
  justify-content: center;
  gap: 25px;
  margin-top: 15px;
}

.lamp-icon {
  font-size: 30px;
  transition: all 0.3s ease;
  opacity: 0.7;
}

.glow-blue { color:#3399FF; animation: pulse 1s infinite alternate; }
.glow-orange { color:#FFA500; animation: pulse 1s infinite alternate; }
.glow-red { color:#FF3333; animation: pulse 1s infinite alternate; }

@keyframes pulse {
  from { transform: scale(1); opacity:1; }
  to { transform: scale(1.3); opacity:0.9; }
}

.lamp-label {
  text-align: center;
  font-size: 12px;
  margin-top: 5px;
  color: #003366;
}

</style>
</head>

<body>

<div class="container">
  <div class="title">MONITORING KEKERUHAN AIR HIDROPOINIK</div>

  <div class="cards">
    <div class="glass-card" id="ntu-card" style="background-color: rgba(51,153,255,0.3);">
      <i class="fas fa-water fa-2x mb-2"></i>
      <h6>Nilai NTU</h6>
      <h3 id="ntu">0</h3>
    </div>

    <div class="glass-card" id="status-card" style="background-color: rgba(51,153,255,0.3);">
      <i class="fas fa-tint fa-2x mb-2" id="main-water-icon"></i>
      <h6>Status Air</h6>
      <div id="status" class="status-text">BERSIH</div>
    </div>
  </div>

  <!-- Bagian tengah air, ganti dari .water-container lama -->
<div class="water-container">
    <div class="glass">
        <div class="water-level" id="waterLevel">
            <div class="wave"></div>
            <div class="wave"></div>
            <!-- Bubble animasi -->
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
        </div>
    </div>
</div>

<style>
/* Hanya untuk ikon air di tengah */
.water-container {
    width: 120px;
    height: 150px;
    margin: 0 auto;
    position: relative;
    perspective: 1000px;
}

.glass {
    width: 120px;
    height: 150px;
    margin: 0 auto;
    background: linear-gradient(to right, rgba(255,255,255,0.1), rgba(255,255,255,0.05), rgba(255,255,255,0.1));
    border: 3px solid rgba(200,200,200,0.5);
    border-radius: 0 0 20px 20px;
    overflow: hidden;
    position: relative;
    box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
}

.water-level {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 70%;
    background: linear-gradient(to bottom, rgba(100,200,255,0.7), rgba(50,150,255,0.8));
    transition: background 0.5s ease;
}

.water-level.keruh {
    background: linear-gradient(to bottom, rgba(255,165,0,0.5), rgba(255,140,0,0.7));
}

.water-level.kotor {
    background: linear-gradient(to bottom, rgba(255,50,50,0.5), rgba(180,0,0,0.8));
}

.wave {
    position: absolute;
    top: -10px;
    left: -50%;
    width: 200%;
    height: 20px;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    animation: wave-motion 3s ease-in-out infinite;
}

.wave:nth-child(2) {
    animation-delay: -1.5s;
    opacity: 0.5;
}

@keyframes wave-motion {
    0%, 100% { transform: translateX(0) translateY(0); }
    50% { transform: translateX(-25%) translateY(-5px); }
}

.bubble {
    position: absolute;
    bottom: 0;
    width: 8px;
    height: 8px;
    background: rgba(255,255,255,0.6);
    border-radius: 50%;
    animation: rise 4s infinite ease-in;
}

.bubble:nth-child(3) { left: 20%; animation-delay: 0s; }
.bubble:nth-child(4) { left: 50%; animation-delay: 1s; width:6px; height:6px; }
.bubble:nth-child(5) { left: 70%; animation-delay: 2s; }
.bubble:nth-child(6) { left: 35%; animation-delay: 0.5s; width:5px; height:5px; }

@keyframes rise {
    0% { bottom:0; opacity:0; }
    10% { opacity:1; }
    100% { bottom:100%; opacity:0; }
}
</style>


  <div class="lamp-container">
    <div class="text-center">
      <i id="lamp-bersih" class="fas fa-tint lamp-icon glow-blue"></i>
      <div class="lamp-label">Bersih</div>
    </div>
    <div class="text-center">
      <i id="lamp-keruh" class="fas fa-tint lamp-icon"></i>
      <div class="lamp-label">Keruh</div>
    </div>
    <div class="text-center">
      <i id="lamp-kotor" class="fas fa-tint lamp-icon"></i>
      <div class="lamp-label">Kotor</div>
    </div>
  </div>

  <div class="alert-text" id="alert"></div>
</div>

<script>
function loadSensor() {
  fetch('/bacasensor')
    .then(res => res.json())
    .then(data => {
      let ntu = data.nilai ?? 0;
      let status = data.status ?? "Data tidak tersedia";

      document.getElementById('ntu').innerText = ntu;

      let statusElem = document.getElementById('status');
      let statusCard = document.getElementById('status-card');
      let ntuCard = document.getElementById('ntu-card');
      let alertText = "";
      let mainIcon = document.getElementById('main-water-icon');

      statusElem.innerText = status;

      // Reset lamp icons
      document.getElementById('lamp-bersih').className="fas fa-tint lamp-icon";
      document.getElementById('lamp-keruh').className="fas fa-tint lamp-icon";
      document.getElementById('lamp-kotor').className="fas fa-tint lamp-icon";

      // Set warna kotak & lampu & ikon air
      if(status==="BERSIH") {
        statusCard.style.backgroundColor = "rgba(51,153,255,0.3)";
        ntuCard.style.backgroundColor = "rgba(51,153,255,0.3)";
        statusElem.style.color = "white";
        document.getElementById('lamp-bersih').classList.add("glow-blue");
        mainIcon.style.color = "#3399FF";
        alertText="";
      } else if(status==="KERUH") {
        statusCard.style.backgroundColor = "rgba(255,165,0,0.3)";
        ntuCard.style.backgroundColor = "rgba(255,165,0,0.3)";
        statusElem.style.color = "white";
        document.getElementById('lamp-keruh').classList.add("glow-orange");
        mainIcon.style.color = "#FFA500";
        alertText="⚠ ALERT: Air keruh, harap ganti air!";
      } else if(status==="KOTOR") {
        statusCard.style.backgroundColor = "rgba(255,51,51,0.3)";
        ntuCard.style.backgroundColor = "rgba(255,51,51,0.3)";
        statusElem.style.color = "white";
        document.getElementById('lamp-kotor').classList.add("glow-red");
        mainIcon.style.color = "#FF3333";
        alertText="⚠ ALERT: Air kotor, segera ganti air!";
      }

      document.getElementById('alert').innerText = alertText;

      // Wave color ikut berubah
      document.getElementById('wave').style.backgroundColor = mainIcon.style.color;
      document.getElementById('wave2').style.backgroundColor = mainIcon.style.color;
    });
}

setInterval(loadSensor, 2000);
loadSensor();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
