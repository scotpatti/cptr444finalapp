<?php

require __DIR__ . '/lib/gadgets.php';

session_start();

// Trivial, harmless app behaviour: a per-visitor note counter + scratch note.
if (!isset($_SESSION['visits'])) {
    $_SESSION['visits'] = 0;
}
$_SESSION['visits']++;

if (isset($_POST['note'])) {
    // Stored only in the session; intentionally mundane.
    $_SESSION['note'] = substr((string) $_POST['note'], 0, 200);
}

$visits = (int) $_SESSION['visits'];
$note   = isset($_SESSION['note']) ? htmlspecialchars($_SESSION['note'], ENT_QUOTES) : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NoteSync</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 640px; margin: 3rem auto; padding: 0 1rem; color: #1d2433; }
    header { border-bottom: 2px solid #e4e8f0; padding-bottom: .75rem; margin-bottom: 1.5rem; }
    h1 { margin: 0; font-size: 1.4rem; }
    .muted { color: #6b7488; font-size: .85rem; }
    form { margin-top: 1.25rem; }
    textarea { width: 100%; height: 5rem; padding: .5rem; border: 1px solid #cdd3e0; border-radius: 6px; font: inherit; }
    button { margin-top: .5rem; padding: .5rem 1rem; border: 0; border-radius: 6px; background: #2b5cff; color: #fff; font: inherit; cursor: pointer; }
    .note { margin-top: 1rem; padding: .75rem; background: #f5f7fb; border-radius: 6px; white-space: pre-wrap; }
  </style>
</head>
<body>
  <header>
    <h1>NoteSync</h1>
    <div class="muted">lightweight scratch notes &middot; v1.4</div>
  </header>

  <p>Welcome back. This is visit <strong><?= $visits ?></strong> in your current session.</p>

  <form method="post">
    <label for="note">Your scratch note</label>
    <textarea id="note" name="note" placeholder="Jot something down..."><?= $note ?></textarea>
    <button type="submit">Save note</button>
  </form>

  <?php if ($note !== ''): ?>
    <div class="note"><?= $note ?></div>
  <?php endif; ?>

  <footer class="muted" style="margin-top:2rem;">
    Notes are kept only for your session. &copy; NoteSync.
  </footer>
</body>
</html>
