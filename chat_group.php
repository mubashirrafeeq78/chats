<!DOCTYPE html>  
<html lang="en">  
<head>  
<meta charset="UTF-8">  
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">  
<title>🖋️ مسائل شرعیہ 🖋️</title>  
<link rel="icon" href="https://cdn-icons-png.flaticon.com/512/1864/1864470.png">  
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
<link href="https://fonts.googleapis.com/css2?family=Noto+Naskh+Arabic:wght@400;700&display=swap" rel="stylesheet">
<style>  
:root { --primary: #075e54; --sent: #dcf8c6; --danger: #ea4335; --send-green: #25d366; --blue-views: #34b7f1; --glass: rgba(255, 255, 255, 0.9); }
* { box-sizing:border-box; font-family:'Segoe UI', Roboto, sans-serif; -webkit-tap-highlight-color:transparent; }
body { margin:0; display:flex; flex-direction:column; height:100dvh; background:#f2f2f2; overflow: hidden; touch-action: none; }

/* Dummy Screen (Dua Screen) */
#dummy-screen { position: fixed; top:0; left:0; width:100%; height:100%; background: white; z-index: 10000; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 25px; direction: rtl; }
#dummy-screen h2 { font-family: 'Noto Naskh Arabic', serif; color: var(--primary); margin-bottom: 30px; border-bottom: 2px solid var(--send-green); padding-bottom: 10px; }
.dua-card { background: #f9f9f9; padding: 25px; border-radius: 15px; border-right: 6px solid var(--primary); box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; width: 100%; max-width: 400px; }
.dua-arabic { font-family: 'Noto Naskh Arabic', serif; font-size: 22px; margin-bottom: 12px; line-height: 1.8; color: #222; }
.dua-trans { font-size: 15px; color: #555; line-height: 1.5; }

/* Security Lock Overlay */
#lock-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #075e54; z-index: 5000; display: none; align-items: center; justify-content: center; transition: 0.5s; opacity: 0; }
.lock-card { background: white; padding: 30px; border-radius: 20px; text-align: center; width: 90%; max-width: 320px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
.lock-card h2 { font-family: 'Noto Naskh Arabic', serif; font-size: 18px; margin-bottom: 20px; color: #333; }

/* Enhanced Secure PIN Inputs */
.pin-input-container { display: flex; gap: 8px; justify-content: center; direction: ltr; }
.pin-digit { width: 35px; height: 45px; border: 2px solid #ddd; border-radius: 8px; text-align: center; font-size: 24px; font-weight: bold; color: var(--primary); background: #f9f9f9; -webkit-text-security: disc; }
.pin-digit:focus { border-color: var(--primary); outline: none; background: white; }

/* App UI Elements */
#welcome-msg { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0.5); background: var(--glass); padding: 20px 40px; border-radius: 50px; z-index: 6000; display: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 2px solid var(--send-green); animation: welcomePop 0.5s forwards; }
@keyframes welcomePop { to { transform: translate(-50%, -50%) scale(1); } }
.app-header { background: var(--primary); color: white; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; z-index: 100; }
.app-header h1 { font-size: 18px; margin: 0; font-family: 'Noto Naskh Arabic', serif; }
#chat-container { flex:1; overflow-y:auto; padding:15px; display:flex; flex-direction:column; gap:12px; background: linear-gradient(270deg,#f5f5f5,#e0f7fa,#ffe0b2,#f5f5f5); background-size:800% 800%; animation:bg-wave 25s infinite; padding-bottom: 20px; touch-action: auto; }
.msg-wrapper { display:flex; align-items: flex-end; gap:8px; width:100%; position:relative; }
.message { padding:10px 14px; border-radius:14px; max-width:75%; background:white; position:relative; }
.msg-wrapper.sent { flex-direction:row-reverse; }
.msg-wrapper.sent .message { background: var(--sent); }
.input-bar { display:flex; align-items:center; padding:10px; gap:10px; background:#f0f0f0; border-top: 1px solid #ddd; }
.input-container { flex:1; background:white; border-radius:25px; padding:6px 14px; display:flex; align-items:center; min-height:45px; }
#message-input { border:none; outline:none; flex:1; font-size:16px; background:transparent; }
.action-circle { width:50px; height:50px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; background: var(--send-green); color:white; flex-shrink: 0; }
#error-toast { position: fixed; top: 20px; left: 50%; transform: translateX(-50%) translateY(-100px); background: white; color: var(--danger); padding: 12px 20px; border-radius: 12px; border: 2px solid var(--danger); z-index: 3000; transition: 0.4s; opacity: 0; }
#error-toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }
#reg-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, #075e54, #25d366); z-index: 1000; display: none; align-items: center; justify-content: center; padding: 20px; }
.reg-card { background: var(--glass); width: 100%; max-width: 350px; padding: 35px 25px; border-radius: 24px; text-align: center; direction: rtl; }
.reg-input { width: 100%; padding: 15px; border-radius: 12px; border: 2px solid #ddd; margin-bottom: 20px; font-size: 18px; text-align: center; }
.reg-btn { background: var(--primary); color: white; border: none; padding: 14px; border-radius: 12px; width: 100%; font-weight: bold; }
@keyframes bg-wave { 0%{background-position:0% 50%;} 50%{background-position:100% 50%;} 100%{background-position:0% 50%;} }
.deleted-placeholder { font-style:italic;color:#888;font-size:13px; }
.voice-row { display:flex; align-items:center; gap:10px; min-width: 200px; }
.voice-progress { flex:1; height:5px; }
.chat-image, .chat-video { max-width: 100%; border-radius: 10px; }
</style>
</head>  
<body>  

<div id="dummy-screen">
    <h2>مسنون دعائیں</h2>
    <div class="dua-card">
        <div class="dua-arabic">اَللّٰھُمَّ اِنِّیْ اَسْئَلُکَ عِلْمًا نَّافِعًا و رِزْقًا طَیِّبًا</div>
        <div class="dua-trans">اے اللہ! میں تجھ سے نفع بخش علم اور پاکیزہ رزق کا سوال کرتا ہوں۔</div>
    </div>
    <div class="dua-card">
        <div class="dua-arabic">بِاسْمِکَ اللہُمَّ اَمُوتُ وَاَحْیَا</div>
        <div class="dua-trans">اے اللہ! میں تیرے ہی نام کے ساتھ مرتا (سوتا) ہوں اور جیتا (جاگتا) ہوں۔</div>
    </div>
    <div class="dua-card">
        <div class="dua-arabic">رَبِّ زِدْنِیْ عِلْمًا</div>
        <div class="dua-trans">اے میرے رب! میرے علم میں اضافہ فرما۔</div>
    </div>
</div>

<div id="lock-overlay">
    <div class="lock-card">
        <h2 style="font-family: 'Noto Naskh Arabic', serif;">6 ہندسوں کا پن کوڈ درج کریں</h2>
        <div class="pin-input-container">
            <input type="password" class="pin-digit" maxlength="1" inputmode="numeric">
            <input type="password" class="pin-digit" maxlength="1" inputmode="numeric">
            <input type="password" class="pin-digit" maxlength="1" inputmode="numeric">
            <input type="password" class="pin-digit" maxlength="1" inputmode="numeric">
            <input type="password" class="pin-digit" maxlength="1" inputmode="numeric">
            <input type="password" class="pin-digit" maxlength="1" inputmode="numeric">
        </div>
    </div>
</div>

<div id="welcome-msg">
    <h2 style="font-family: 'Noto Naskh Arabic', serif; color: var(--primary);">خوش آمدید</h2>
</div>

<div class="app-header">
    <span class="material-symbols-outlined" onclick="location.reload()" style="cursor:pointer">lock</span>
    <h1>مسائل شرعیہ</h1>
    <span style="width:24px"></span>
</div>

<div id="error-toast"><span id="error-toast-msg"></span></div>

<div id="reg-overlay">
    <div class="reg-card">
        <h2 style="font-family: 'Noto Naskh Arabic', serif;">موبائل نمبر درج کریں</h2>
        <input type="tel" id="reg-name-input" class="reg-input" placeholder="03XXXXXXXXX" maxlength="11">
        <button onclick="registerUser()" class="reg-btn">آگے بڑھیں</button>
    </div>
</div>

<div id="chat-container"></div>  

<div class="input-bar">  
  <div class="input-container">  
    <label for="media-upload" style="cursor:pointer; color:#666; margin-right:10px"><span class="material-symbols-outlined">attach_file</span></label>
    <input type="file" id="media-upload" hidden accept="image/*,video/*" onchange="handleMediaUpload(this)">
    <input type="text" id="message-input" placeholder="Type a message..." autocomplete="off">  
  </div>  
  <div id="action-btn" class="action-circle">  
    <span id="send-icon" class="material-symbols-outlined">send</span>  
  </div>  
</div>  

<script>
// --- Configuration & State ---
const MASTER_PIN = "123456"; 
let swipeCount = 0, lastY = 0, direction = null;
const dummy = document.getElementById('dummy-screen'), lock = document.getElementById('lock-overlay'), pinInputs = document.querySelectorAll('.pin-digit');

// --- 3-Finger Gesture Secret Trigger ---
dummy.addEventListener('touchstart', (e) => {
    if (e.touches.length === 3) { lastY = e.touches[0].clientY; swipeCount = 0; direction = null; }
}, {passive: false});

dummy.addEventListener('touchmove', (e) => {
    if (e.touches.length === 3) {
        let diff = e.touches[0].clientY - lastY;
        if (Math.abs(diff) > 40) {
            let newDir = diff > 0 ? 'down' : 'up';
            if (newDir !== direction) {
                direction = newDir; swipeCount++;
                if (swipeCount >= 4) { dummy.style.display = 'none'; lock.style.display = 'flex'; setTimeout(()=>lock.style.opacity='1', 10); pinInputs[0].focus(); }
            }
            lastY = e.touches[0].clientY;
        }
    }
}, {passive: false});

// --- PIN Logic ---
pinInputs.forEach((input, index) => {
    input.addEventListener('input', (e) => {
        if (e.target.value && index < pinInputs.length - 1) pinInputs[index+1].focus();
        let code = ""; pinInputs.forEach(i => code += i.value);
        if (code.length === 6) {
            if (code === MASTER_PIN) {
                lock.style.display = 'none';
                document.getElementById('welcome-msg').style.display = 'block';
                setTimeout(() => { document.getElementById('welcome-msg').style.display = 'none'; checkUser(); }, 1500);
            } else {
                showError("غلط پن کوڈ"); pinInputs.forEach(i => i.value = ""); pinInputs[0].focus();
            }
        }
    });
    input.addEventListener('keydown', (e) => { if (e.key === "Backspace" && !e.target.value && index > 0) pinInputs[index-1].focus(); });
});

// --- App Core Logic ---
function showError(m) { const t = document.getElementById('error-toast'); document.getElementById('error-toast-msg').innerText = m; t.classList.add('show'); setTimeout(()=>t.classList.remove('show'), 3000); }

function checkUser() {
    if(!localStorage.getItem('user_id')) document.getElementById('reg-overlay').style.display = 'flex';
    else { document.getElementById('reg-overlay').style.display = 'none'; initChat(); }
}

async function registerUser() {
    const val = document.getElementById('reg-name-input').value;
    if(val.length < 11) return showError("درست نمبر درج کریں");
    try {
        const res = await fetch('register_user.php', { method:'POST', body: new URLSearchParams({'full_name': val}) });
        const data = await res.json();
        if(data.success) { localStorage.setItem('user_id', data.user_id); checkUser(); }
    } catch(e) { showError("رابطے میں خرابی"); }
}

// --- Chat Integration ---
let lastId = 0;
function initChat() {
    fetchMsgs();
    setInterval(fetchMsgs, 4000);
}

async function fetchMsgs() {
    try {
        const res = await fetch(`fetch_messages.php?after_id=${lastId}`);
        const data = await res.json();
        if(data.success && data.messages.length > 0) {
            data.messages.forEach(m => {
                if(!document.getElementById('msg-'+m.id)) renderMsg(m);
                lastId = Math.max(lastId, m.id);
            });
            document.getElementById('chat-container').scrollTop = document.getElementById('chat-container').scrollHeight;
        }
    } catch(e) {}
}

function renderMsg(m) {
    const isMine = m.user_id == localStorage.getItem('user_id');
    let body = m.message_content;
    if(m.is_deleted == 1) body = `<div class="deleted-placeholder">پیغام حذف کر دیا گیا</div>`;
    else if(m.message_type === 'image') body = `<img src="${m.message_content}" class="chat-image">`;
    else if(m.message_type === 'video') body = `<video src="${m.message_content}" class="chat-video" controls></video>`;
    
    const html = `<div class="msg-wrapper ${isMine?'sent':''}" id="msg-${m.id}"><div class="message"><div style="font-size:10px; font-weight:bold; color:var(--primary); margin-bottom:5px">${isMine?'You':m.full_name}</div>${body}</div></div>`;
    document.getElementById('chat-container').insertAdjacentHTML('beforeend', html);
}

document.getElementById('action-btn').onclick = async () => {
    const input = document.getElementById('message-input');
    if(!input.value.trim()) return;
    const msg = input.value; input.value = '';
    const fd = new FormData();
    fd.append('message_type', 'text');
    fd.append('message_content', msg);
    fd.append('user_id', localStorage.getItem('user_id'));
    await fetch('save_message.php', { method: 'POST', body: fd });
    fetchMsgs();
};

async function handleMediaUpload(el) {
    if(!el.files[0]) return;
    const fd = new FormData();
    fd.append('media_file', el.files[0]);
    fd.append('message_type', el.files[0].type.startsWith('image') ? 'image' : 'video');
    fd.append('user_id', localStorage.getItem('user_id'));
    await fetch('save_message.php', { method: 'POST', body: fd });
    fetchMsgs();
}
</script>
</body>
</html>
