<?php
/**
 * HR panel - akrutideveloper.com/hr/
 * Login page, and after login the "Career openings" manager (add / edit / hide / delete / reorder).
 * The list itself is changed through hr/api.php (hr/hr.js); this page only renders the shell.
 */
require __DIR__ . '/../includes/hr-auth.php';

hr_security_headers();
hr_session_start();

$error  = '';
$action = $_POST['action'] ?? '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hr_csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'Your page was open too long. Please try again.';
    } elseif ($action === 'logout') {
        hr_logout();
        header('Location: ./?bye=1', true, 303);
        exit;
    } elseif ($action === 'login') {
        $wait = hr_login_locked();
        if ($wait > 0) {
            $error = 'Too many wrong attempts. Please try again in ' . ceil($wait / 60) . ' minute(s).';
        } else {
            $user = is_string($_POST['username'] ?? null) ? $_POST['username'] : '';
            $pass = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            if ($user !== '' && $pass !== '' && hr_check_credentials($user, $pass)) {
                hr_login_reset();
                hr_login();
                header('Location: ./', true, 303);
                exit;
            }
            hr_login_failed();
            usleep(400000);
            $left  = HR_LOGIN_MAX_FAILS - count(hr_attempts());
            $error = 'Wrong username or password.' . ($left > 0 && $left <= 2 ? " {$left} attempt(s) left before a 15-minute lock." : '');
            if ($left <= 0) {
                $error = 'Too many wrong attempts. Please try again in 15 minutes.';
            }
        }
    }
}

$loggedIn = hr_logged_in();
$csrf     = hr_csrf_token();
$v        = '20261127c';
$year     = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#000000">
  <meta name="csrf-token" content="<?= hr_h($csrf) ?>">
  <title><?= $loggedIn ? 'Career openings' : 'HR login' ?> | Akruti Developer HR</title>
  <link rel="icon" href="../assets/images/brand/favicon.png" type="image/png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="hr.css?v=<?= $v ?>">
</head>

<?php if (!$loggedIn): ?>
<body class="hr-login-page">
  <div class="login-shell">
    <!-- photo side (same image + overlay as the career page header) -->
    <aside class="login-hero">
      <a href="../home" class="login-hero-logo"><img src="../assets/images/brand/akruti-logo-white.svg" alt="Akruti Developer" width="180" height="73"></a>
      <div class="login-hero-text">
        <p class="eyebrow">HR panel</p>
        <h1>Manage career openings</h1>
        <p>Add, edit, hide and reorder the jobs shown on the Akruti Developer career page.</p>
      </div>
    </aside>

    <!-- sign in -->
    <main class="login-main">
      <div class="login-box">
        <h2 class="section-heading">Sign in</h2>
        <p class="login-sub">Use your HR username and password.</p>

        <?php if ($error !== ''): ?>
          <p class="alert alert-error" role="alert"><?= hr_h($error) ?></p>
        <?php elseif (isset($_GET['bye'])): ?>
          <p class="alert alert-ok" role="status">You are logged out.</p>
        <?php endif; ?>

        <form method="post" action="./" class="login-form" autocomplete="on">
          <input type="hidden" name="action" value="login">
          <input type="hidden" name="csrf" value="<?= hr_h($csrf) ?>">
          <div class="field">
            <label for="hr-user">Username</label>
            <input id="hr-user" type="text" name="username" required maxlength="60" autocomplete="username" autocapitalize="none" spellcheck="false" autofocus>
          </div>
          <div class="field field-password">
            <label for="hr-pass">Password</label>
            <input id="hr-pass" type="password" name="password" required maxlength="128" autocomplete="current-password">
            <button type="button" class="pw-toggle" data-for="hr-pass" aria-controls="hr-pass" aria-pressed="false">Show</button>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>
        <a class="back-link" href="../career"><span aria-hidden="true">&larr;</span> Back to the career page</a>
      </div>
      <p class="login-copy">&copy; <?= $year ?> Akruti Developer. All rights reserved.</p>
    </main>
  </div>
  <script src="hr.js?v=<?= $v ?>"></script>
</body>

<?php else: ?>
<body class="hr-app">
  <!-- header: same look as the website page headers -->
  <header class="app-hero">
    <div class="app-bar">
      <a href="./" class="brand"><img src="../assets/images/brand/akruti-logo-white.svg" alt="Akruti Developer" width="140" height="57"><span class="brand-tag">HR panel</span></a>
      <nav class="app-actions" aria-label="Account">
        <a href="../career" target="_blank" rel="noopener" class="hbtn"><span class="lbl-long">View career page</span><span class="lbl-short">Career page</span> <span class="ext" aria-hidden="true">↗</span></a>
        <button type="button" class="hbtn" id="openPassword"><span class="lbl-long">Change password</span><span class="lbl-short">Password</span></button>
        <form method="post" action="./" class="inline-form">
          <input type="hidden" name="action" value="logout">
          <input type="hidden" name="csrf" value="<?= hr_h($csrf) ?>">
          <button type="submit" class="hbtn hbtn-ghost">Log out</button>
        </form>
      </nav>
    </div>
    <div class="app-hero-text">
      <p class="eyebrow">Career page</p>
      <h1>Career openings</h1>
      <p>Openings you add here appear on the <a href="../career" target="_blank" rel="noopener">career page</a> right away, in the same order as this list.</p>
    </div>
  </header>

  <main class="wrap">
    <!-- Add / edit -->
    <section class="panel form-panel" id="formCard" aria-labelledby="formTitle">
      <h2 class="section-heading" id="formTitle">Add an opening</h2>
      <form id="jobForm" class="job-form" novalidate autocomplete="off">
        <input type="hidden" name="id" value="">
        <div class="form-grid">
          <div class="field field-title">
            <label for="jf-title">Position <span class="star" aria-hidden="true">*</span></label>
            <input id="jf-title" type="text" name="title" required maxlength="<?= JOB_LIMITS['title'] ?>" placeholder="e.g. Site Engineer">
          </div>
          <div class="field">
            <label for="jf-location">Location <span class="star" aria-hidden="true">*</span></label>
            <input id="jf-location" type="text" name="location" required maxlength="<?= JOB_LIMITS['location'] ?>" value="Pune" placeholder="e.g. Pune">
          </div>
          <div class="field">
            <label for="jf-exp">Experience <span class="star" aria-hidden="true">*</span></label>
            <input id="jf-exp" type="text" name="experience" required maxlength="<?= JOB_LIMITS['experience'] ?>" placeholder="e.g. 2+ years" list="expList">
            <datalist id="expList">
              <option value="Fresher"><option value="0–1+ years"><option value="1+ years"><option value="2+ years">
              <option value="3+ years"><option value="4+ years"><option value="5+ years"><option value="10–15+ years">
            </datalist>
          </div>
        </div>
        <div class="form-foot">
          <div class="visibility">
            <label class="switch">
              <input type="checkbox" name="visible" checked>
              <span class="switch-track" aria-hidden="true"></span>
              <span class="switch-text">Show on the website</span>
            </label>
            <p class="hint">Switch off to save it as hidden (draft). You can show it later.</p>
          </div>
          <div class="form-actions">
            <button type="button" class="btn btn-outline" id="cancelEdit" hidden>Cancel</button>
            <button type="submit" class="btn btn-primary" id="saveBtn">Add opening</button>
          </div>
        </div>
      </form>
    </section>

    <!-- List -->
    <section class="list-panel" aria-labelledby="listTitle">
      <div class="list-head">
        <h2 class="section-heading" id="listTitle">Openings <span class="count" id="jobCount"></span></h2>
        <p class="hint">Drag <span class="grip-inline" aria-hidden="true">⠿</span> to change the order. New openings are added at the top.</p>
      </div>
      <div class="list-cols" id="listCols" aria-hidden="true"><span></span><span>Position</span><span>Location</span><span>Experience</span><span>Status</span><span>Actions</span></div>
      <ol class="job-list" id="jobList" aria-describedby="listTitle"></ol>
      <p class="empty" id="emptyMsg" hidden>No openings yet. Add the first one with the form above.</p>
    </section>
  </main>

  <footer class="app-foot">
    <p>&copy; <?= $year ?> Akruti Developer &middot; HR panel</p>
    <p>Signed in as <strong><?= hr_h(HR_USERNAME) ?></strong></p>
  </footer>

  <!-- Change password -->
  <dialog class="dialog" id="pwDialog" aria-labelledby="pwTitle">
    <form id="pwForm" novalidate>
      <h2 class="section-heading" id="pwTitle">Change password</h2>
      <input type="text" name="username" value="<?= hr_h(HR_USERNAME) ?>" autocomplete="username" hidden>
      <div class="field">
        <label for="pw-current">Current password</label>
        <input id="pw-current" type="password" name="current" required autocomplete="current-password" maxlength="128">
      </div>
      <div class="field">
        <label for="pw-new">New password</label>
        <input id="pw-new" type="password" name="new" required autocomplete="new-password" minlength="<?= HR_MIN_PASSWORD ?>" maxlength="72">
      </div>
      <div class="field">
        <label for="pw-confirm">Confirm new password</label>
        <input id="pw-confirm" type="password" name="confirm" required autocomplete="new-password" minlength="<?= HR_MIN_PASSWORD ?>" maxlength="72">
      </div>
      <p class="hint">At least <?= HR_MIN_PASSWORD ?> characters, with a letter and a number. Other devices will be logged out.</p>
      <p class="alert alert-error" id="pwError" role="alert" hidden></p>
      <div class="form-actions">
        <button type="button" class="btn btn-outline" data-close>Cancel</button>
        <button type="submit" class="btn btn-primary">Save password</button>
      </div>
    </form>
  </dialog>

  <div class="toast" id="toast" role="status" aria-live="polite" hidden></div>

  <script type="application/json" id="initialJobs"><?= json_encode(jobs_load(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
  <script src="hr.js?v=<?= $v ?>"></script>
</body>
<?php endif; ?>
</html>
