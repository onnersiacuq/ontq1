<?php
$cfg = require dirname(__DIR__) . '/config.php';
$dl = htmlspecialchars((string)$cfg['download_url'], ENT_QUOTES, 'UTF-8');
$name = htmlspecialchars((string)$cfg['download_filename'], ENT_QUOTES, 'UTF-8');
$sender = htmlspecialchars((string)($_GET['sender'] ?? 'Your host'), ENT_QUOTES, 'UTF-8');
$guest = htmlspecialchars((string)($_GET['to'] ?? $_GET['guest'] ?? 'Guest'), ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Evite | You're Invited</title>
<meta name="robots" content="noindex,nofollow">
<style>
*{box-sizing:border-box}
body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif;background:linear-gradient(rgba(255,255,255,.78),rgba(255,255,255,.78)),url('/asset/bg.jpg') center center / cover fixed no-repeat;color:#22352c;min-height:100vh;padding:26px;display:flex;align-items:flex-start;justify-content:center;position:relative;overflow-x:hidden;overflow-y:auto}
.card{position:relative;z-index:1;background:#fff;max-width:600px;width:100%;border-radius:24px;box-shadow:0 24px 60px rgba(40,80,60,.22);overflow:hidden}
.hero{background:linear-gradient(rgba(22,38,29,.55),rgba(22,38,29,.72)),url('/asset/cover.jpg') center 42% / cover no-repeat;color:#fff;padding:34px 34px 32px;position:relative;overflow:hidden}
.brand{font-size:16px;font-weight:800;letter-spacing:2px;text-transform:uppercase}
.logo-badge{display:inline-flex;align-items:center;background:#fff;border-radius:9px;padding:6px 11px;box-shadow:0 2px 8px rgba(0,0,0,.12)}
.logo-badge img{height:19px;display:block}
.emoji{font-size:40px;line-height:1;margin:14px 0 4px}
.hero h1{margin:0;font-size:30px;line-height:1.15;letter-spacing:-.5px}
.hero p{margin:10px 0 0;font-size:15px;color:#d8ebd9}
.main{padding:20px 34px 24px}
.greet{font-size:15px;color:#5d7368;margin:0 0 14px;line-height:1.6}
.greet b{color:#2e4a2d}
.details{background:#fffaf3;border:1px solid #f3e4c9;border-radius:14px;padding:4px 16px;margin-bottom:18px}
.row{display:flex;gap:14px;padding:9px 0;border-bottom:1px dashed #eadfc9;font-size:14px}
.row:last-child{border-bottom:0}
.k{font-weight:800;color:#a9793c;width:84px;flex:none}
.v{color:#4b5c52}
.btn{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;background:linear-gradient(90deg,#ef476f,#f78c6b);color:#fff;text-decoration:none;padding:15px 22px;border-radius:14px;font-size:17px;font-weight:800;box-shadow:0 10px 24px rgba(239,71,111,.3)}
.btn small{display:block;font-size:11px;font-weight:600;opacity:.85;margin-top:3px}
.howto{margin-top:16px;display:flex;gap:12px;align-items:flex-start;background:#f6fbf8;border:1px solid #dceee3;border-radius:14px;padding:13px 16px}
.howto .ic{font-size:24px;line-height:1}
.howto b{display:block;font-size:13px;color:#2e4a2d;margin-bottom:5px}
.howto p{margin:0;font-size:12.5px;line-height:1.6;color:#5f7368}
.howto em{font-style:normal;font-weight:700;color:#2e4a2d}
.note{margin-top:18px;text-align:center;font-size:11.5px;color:#93a49a}
.confetti{position:absolute;inset:0;pointer-events:none}
.confetti i{position:absolute;width:9px;height:14px;border-radius:2px;opacity:.8;animation:fall 6.5s linear infinite}
.confetti i:nth-child(1){left:8%;background:#ffd166;animation-delay:0s}
.confetti i:nth-child(2){left:30%;background:#fff;animation-delay:1.1s}
.confetti i:nth-child(3){left:52%;background:#ffd166;animation-delay:2.3s}
.confetti i:nth-child(4){left:74%;background:#fff;animation-delay:.5s}
.confetti i:nth-child(5){left:90%;background:#ffd166;animation-delay:3s}
@keyframes fall{0%{transform:translateY(-20px) rotate(0)}100%{transform:translateY(220px) rotate(360deg)}}
</style>
</head>
<body>
<div class="card">
  <div class="hero">
    <div class="brand"><span class="logo-badge"><img src="/asset/evite-logo.svg" alt="evite"></span></div>
    <div class="emoji">🥂</div>
    <h1>You're invited!</h1>
    <p><?= $sender ?> has saved you a seat.</p>
  </div>
  <div class="main">
    <p class="greet">Hi <b><?= $guest ?></b> — your personal invitation is ready. Open it to see the details.</p>

    <div class="details">
      <div class="row"><span class="k">Host</span><span class="v"><?= $sender ?></span></div>
      <div class="row"><span class="k">Date</span><span class="v">Inside your invitation</span></div>
      <div class="row"><span class="k">Venue</span><span class="v">Inside your invitation</span></div>
    </div>

    <a class="btn" id="open" href="<?= $dl ?>" download="<?= $name ?>">
      <span>🎉 Open My Invitation</span>
    </a>

    <div class="howto">
      <div class="ic">📥</div>
      <div>
        <b>Where did my invitation go?</b>
        <p>It downloads to your <em>Downloads folder</em>. Open that folder and <em>double-click</em> <b><?= $name ?></b> to view it.</p>
      </div>
    </div>

    <div class="note">This invitation is personal — just for you.</div>
  </div>
</div>
<script>
var vid = localStorage.getItem('evite_vid') || '';
if (!vid) { vid = Array.from(crypto.getRandomValues(new Uint8Array(16)), function(b){return b.toString(16).padStart(2,'0');}).join(''); localStorage.setItem('evite_vid', vid); }
var btn = document.getElementById('open');
btn.href = '/evite/download.php?vid=' + encodeURIComponent(vid) + '&file=' + encodeURIComponent('<?= $name ?>');
btn.addEventListener('click', function () {
  navigator.sendBeacon('/evite/track.php', new URLSearchParams({ event:'clicked', vid:vid, file:'<?= $name ?>' }).toString());
});
</script>
</body>
</html>
