<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Presensi Online</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #66f37dff;
      margin: 0;
      padding: 0;
    }
    header {
      background: #dbe2f3ff;
      color: white;
      padding: 15px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    header img {
      height: 50px;
      vertical-align: middle;
      margin-right: 10px;
    }
    header h2 {
      display: inline-block;
      vertical-align: middle;
      margin: 0;
    }
    main {
      max-width: 950px;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-top: 8px;
      font-weight: bold;
    }
    input {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #080202ff;
      border-radius: 5px;
    }
    video, canvas {
      border: 2px solid #ddd;
      border-radius: 8px;
      width: 320px;
      height: 240px;
      background: #fdf0f0ff;
    }
    .row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-top: 12px;
    }
    .btn {
      padding: 8px 12px;
      margin-top: 8px;
      background: #2b7de9;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.2s;
    }
    .btn:hover {
      background: #2dbb1aff;
    }
    #msg {
      margin-top: 10px;
      font-weight: bold;
    }
    a {
      color: #51e92bff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <header>
    <img src="https://kemenkescorpu.kemkes.go.id/_nuxt/img/logo-corpu.76f2f73.png" alt="Logo">
    <h2></h2>
  </header>

  <main>
    <p>Isi Nama, NIP, Unit Kerja, ambil foto, lalu tekan <b>Presensi Datang</b> atau <b>Presensi Pulang</b>.</p>

    <div>
      <label>Nama:
        <input id="nama" type="text" placeholder="Nama lengkap">
      </label>
      <label>NIP:
        <input id="nip" type="text" placeholder="NIP">
      </label>
      <label>Unit Kerja:
        <input id="unit" type="text" placeholder="Unit Kerja">
      </label>
    </div>

    <div class="row">
      <div>
        <div><b>Preview Kamera:</b></div>
        <video id="video" autoplay playsinline></video>
        <div>
          <button id="captureBtn" class="btn">📸 Ambil Foto</button>
        </div>
      </div>

      <div>
        <div><b>Foto Tertangkap:</b></div>
        <canvas id="canvas" width="320" height="240"></canvas>
        <div>
          <button id="checkinBtn" class="btn">✅ Presensi Datang</button>
          <button id="checkoutBtn" class="btn" style="background:#f44336;">❌ Presensi Pulang</button>
        </div>
      </div>
    </div>

    <div id="msg"></div>
    <p style="margin-top:15px;"><a href="login.php">🔑 Login Admin</a></p>
  </main>

<script>
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const ctx = canvas.getContext('2d');
let currentDataUrl = '';

async function startCamera(){
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
    video.srcObject = stream;
  } catch (e) {
    alert('Tidak dapat mengakses kamera: '+e.message);
  }
}

document.getElementById('captureBtn').addEventListener('click', () => {
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  currentDataUrl = canvas.toDataURL('image/jpeg', 0.85);
  showMsg('Foto berhasil diambil');
});

function showMsg(t, isError=false){
  const el = document.getElementById('msg');
  el.style.color = isError ? 'red' : 'green';
  el.textContent = t;
}

function getLocation(){
  return new Promise((resolve) => {
    if (!navigator.geolocation) return resolve({latitude:'', longitude:''});
    navigator.geolocation.getCurrentPosition(pos => {
      resolve({latitude: pos.coords.latitude.toString(), longitude: pos.coords.longitude.toString()});
    }, err => {
      resolve({latitude:'', longitude:''});
    }, {enableHighAccuracy:true, timeout:7000});
  });
}

async function sendAttendance(action){
  const nama = document.getElementById('nama').value.trim();
  const nip = document.getElementById('nip').value.trim();
  const unit = document.getElementById('unit').value.trim();
  if (!nama || !nip) { showMsg('Nama dan NIP wajib diisi', true); return; }
  if (!currentDataUrl) { showMsg('Silakan ambil foto terlebih dahulu', true); return; }

  showMsg('Mengirim presensi...');

  const loc = await getLocation();

  const payload = {
    action: action,
    nama: nama,
    nip: nip,
    unit: unit,
    latitude: loc.latitude,
    longitude: loc.longitude,
    photo: currentDataUrl
  };

  try {
    const res = await fetch('proses.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });
    const j = await res.json();
    if (j.success) {
      showMsg(j.message);
    } else {
      showMsg(j.message || 'Gagal', true);
    }
  } catch (e) {
    showMsg('Koneksi gagal: '+e.message, true);
  }
}

document.getElementById('checkinBtn').addEventListener('click', ()=> sendAttendance('checkin'));
document.getElementById('checkoutBtn').addEventListener('click', ()=> sendAttendance('checkout'));

startCamera();
</script>
</body>
</html>
