<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

require_login();

$slots = get_image_slots();
$manifest = load_manifest();
$token = csrf_token();

$status = $_GET['status'] ?? '';
$message = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Image Dashboard — Paws of Hope Uganda</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --deepblue:#1E3A5F; --deepblue2:#142a47; --orange:#F4A261; --orange2:#e08b45;
    --cream:#FFF8F0; --lightgray:#F5F5F5; --ink:#23282B;
  }
  *{box-sizing:border-box;}
  body{
    margin:0; font-family:'Inter', sans-serif; color:var(--ink); background:var(--lightgray);
    -webkit-font-smoothing:antialiased;
  }
  a{color:inherit;}
  h1,h2,h3,.font-display{font-family:'Fraunces', serif; margin:0;}

  header.topbar{
    background:var(--deepblue); color:#fff; padding:18px 28px;
    display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;
  }
  .brand{display:flex; align-items:center; gap:10px; font-family:'Fraunces', serif; font-weight:700; font-size:18px;}
  .topbar-right{display:flex; align-items:center; gap:16px; font-size:14px;}
  .topbar-right a{
    background:rgba(255,255,255,0.12); padding:8px 16px; border-radius:999px;
    text-decoration:none; font-weight:600; transition:background .2s ease;
  }
  .topbar-right a:hover{background:rgba(255,255,255,0.22);}
  .view-site-link{background:var(--orange) !important; color:var(--deepblue2) !important;}
  .view-site-link:hover{background:var(--orange2) !important;}

  main{max-width:1100px; margin:0 auto; padding:36px 24px 80px;}
  .page-title{font-size:28px; font-weight:700; color:var(--deepblue); margin-bottom:6px;}
  .page-sub{color:#6b7280; font-size:14px; margin-bottom:28px;}

  .banner{
    padding:14px 18px; border-radius:14px; font-size:14px; font-weight:500; margin-bottom:24px;
    display:flex; align-items:center; gap:10px;
  }
  .banner.success{background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0;}
  .banner.error{background:#fef2f2; color:#b91c1c; border:1px solid #fecaca;}

  .grid{
    display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:24px;
  }
  .card{
    background:#fff; border-radius:20px; padding:20px; box-shadow:0 4px 16px rgba(30,58,95,0.07);
    border:1px solid rgba(30,58,95,0.06); display:flex; flex-direction:column;
    scroll-margin-top:24px;
  }
  .card.just-updated{ outline:2px solid var(--orange); }
  .preview{
    width:100%; height:160px; border-radius:14px; background:var(--lightgray);
    overflow:hidden; margin-bottom:14px; display:flex; align-items:center; justify-content:center;
    color:#9ca3af; font-size:13px; position:relative;
  }
  .preview img{width:100%; height:100%; object-fit:cover; display:block;}
  .slot-label{font-weight:700; font-size:15px; color:var(--deepblue); margin-bottom:4px;}
  .slot-hint{font-size:12.5px; color:#6b7280; margin-bottom:4px; line-height:1.5;}
  .slot-rec{font-size:11.5px; color:#9ca3af; margin-bottom:14px;}

  .file-row{display:flex; gap:8px; margin-bottom:10px;}
  .file-input-wrap{
    flex:1; position:relative; overflow:hidden; border:1px dashed rgba(30,58,95,0.25);
    border-radius:10px; padding:9px 10px; font-size:12.5px; color:#6b7280; text-align:center;
    cursor:pointer; transition:border-color .2s ease, background .2s ease;
  }
  .file-input-wrap:hover{border-color:var(--orange); background:#fffaf3;}
  .file-input-wrap input[type=file]{
    position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%;
  }
  .file-input-wrap.has-file{border-color:var(--orange); color:var(--deepblue); font-weight:600; background:#fffaf3;}

  .btn-upload{
    background:var(--deepblue); color:#fff; border:none; border-radius:10px;
    padding:9px 16px; font-size:13px; font-weight:600; cursor:pointer; transition:background .2s ease;
    white-space:nowrap;
  }
  .btn-upload:hover{background:var(--deepblue2);}
  .btn-upload:disabled{background:#a9b6c4; cursor:not-allowed;}

  .card-footer{display:flex; align-items:center; justify-content:space-between; margin-top:auto; padding-top:10px;}
  .btn-delete{
    background:none; border:none; color:#b91c1c; font-size:12.5px; font-weight:600;
    cursor:pointer; padding:4px 0; text-decoration:underline;
  }
  .btn-delete:hover{color:#7f1d1d;}
  .current-tag{font-size:11px; color:#9ca3af;}

  footer.dash-footer{
    text-align:center; font-size:12px; color:#9ca3af; padding:24px;
  }

  @media(max-width:600px){
    header.topbar{padding:14px 18px;}
    main{padding:24px 16px 60px;}
  }
</style>
</head>
<body>

<header class="topbar">
  <div class="brand"><span aria-hidden="true">🐾</span> Paws of Hope Uganda — Dashboard</div>
  <div class="topbar-right">
    <span>Signed in as <strong><?= htmlspecialchars($_SESSION['paws_admin_username'] ?? 'admin') ?></strong></span>
    <a href="../index.html" class="view-site-link" target="_blank">View Site ↗</a>
    <a href="logout.php">Log Out</a>
  </div>
</header>

<main>
  <div class="page-title">Site Images</div>
  <p class="page-sub">Upload a new photo for any section below. Each new upload automatically replaces the previous one for that spot.</p>

  <?php if ($status === 'success' && $message): ?>
    <div class="banner success">✅ <?= htmlspecialchars($message) ?></div>
  <?php elseif ($status === 'error' && $message): ?>
    <div class="banner error">⚠️ <?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <div class="grid">
    <?php foreach ($slots as $slotKey => $slot):
      $hasImage = !empty($manifest[$slotKey]) && file_exists(UPLOADS_DIR . '/' . $manifest[$slotKey]);
      $imageUrl = $hasImage ? UPLOADS_URL . '/' . $manifest[$slotKey] . '?v=' . filemtime(UPLOADS_DIR . '/' . $manifest[$slotKey]) : null;
    ?>
    <div class="card" id="slot-<?= htmlspecialchars($slotKey) ?>">
      <div class="preview">
        <?php if ($imageUrl): ?>
          <img src="<?= htmlspecialchars($imageUrl) ?>" alt="Current <?= htmlspecialchars($slot['label']) ?>">
        <?php else: ?>
          No image uploaded yet
        <?php endif; ?>
      </div>

      <div class="slot-label"><?= htmlspecialchars($slot['label']) ?></div>
      <div class="slot-hint"><?= htmlspecialchars($slot['hint']) ?></div>
      <div class="slot-rec">Recommended: <?= htmlspecialchars($slot['recommended']) ?> · JPG, PNG or WEBP, up to 5MB</div>

      <form method="post" action="actions.php" enctype="multipart/form-data" class="upload-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
        <input type="hidden" name="action" value="upload">
        <input type="hidden" name="slot" value="<?= htmlspecialchars($slotKey) ?>">
        <div class="file-row">
          <label class="file-input-wrap">
            <span class="file-label-text">Choose image…</span>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
          </label>
          <button type="submit" class="btn-upload">Upload</button>
        </div>
      </form>

      <div class="card-footer">
        <span class="current-tag"><?= $hasImage ? 'Custom image set' : 'Using site default' ?></span>
        <?php if ($hasImage): ?>
          <form method="post" action="actions.php" onsubmit="return confirm('Remove this image and revert to the default?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="slot" value="<?= htmlspecialchars($slotKey) ?>">
            <button type="submit" class="btn-delete">Remove</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</main>

<footer class="dash-footer">Paws of Hope Uganda · Owner Dashboard</footer>

<script>
  // Show the chosen filename and highlight the input once a file is picked.
  document.querySelectorAll('.file-input-wrap input[type=file]').forEach(function(input){
    input.addEventListener('change', function(){
      const wrap = input.closest('.file-input-wrap');
      const label = wrap.querySelector('.file-label-text');
      if (input.files && input.files[0]) {
        wrap.classList.add('has-file');
        label.textContent = input.files[0].name;
      } else {
        wrap.classList.remove('has-file');
        label.textContent = 'Choose image…';
      }
    });
  });

  // Disable the submit button after click to prevent double-uploads, and show a loading state.
  document.querySelectorAll('.upload-form').forEach(function(form){
    form.addEventListener('submit', function(){
      const btn = form.querySelector('.btn-upload');
      const fileInput = form.querySelector('input[type=file]');
      if (!fileInput.files || !fileInput.files[0]) return; // let browser required-field validation handle it
      btn.disabled = true;
      btn.textContent = 'Uploading…';
    });
  });

  // If we arrived at a specific slot via #slot-xxx (after a redirect), highlight that card briefly.
  if (location.hash && location.hash.startsWith('#slot-')) {
    const el = document.querySelector(location.hash);
    if (el) {
      el.classList.add('just-updated');
      el.scrollIntoView({behavior:'smooth', block:'center'});
      setTimeout(() => el.classList.remove('just-updated'), 2500);
    }
  }
</script>

</body>
</html>
