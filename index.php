<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$topics = [
    'agentic-ai' => 'Agentic AI systems',
    'rag' => 'Retrieval-augmented generation',
    'evaluation' => 'LLM evaluation',
    'open-source' => 'Open-source tooling',
];
$experienceLevels = [
    'student' => 'Student / exploring',
    'early-career' => 'Early career',
    'practitioner' => 'Working practitioner',
];
$data = [
    'name' => '',
    'email' => '',
    'organization' => '',
    'topic' => '',
    'experience' => '',
    'note' => '',
];
$errors = [];
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

if ($submitted) {
    foreach ($data as $key => $_) {
        $data[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    if ($data['name'] === '' || strlen($data['name']) > 300) {
        $errors['name'] = 'Enter your name (up to 100 characters).';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!array_key_exists($data['topic'], $topics)) {
        $errors['topic'] = 'Choose one of the listed topics.';
    }
    if (!array_key_exists($data['experience'], $experienceLevels)) {
        $errors['experience'] = 'Choose an experience level.';
    }
    if (strlen($data['organization']) > 360) {
        $errors['organization'] = 'Keep this field under 120 characters.';
    }
    if (strlen($data['note']) > 1500) {
        $errors['note'] = 'Keep your note under 500 characters.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Workshop registration form demo for a technology session on modern AI systems.">
  <meta name="theme-color" content="#f5f0e7">
  <title>Session Registration | Fieldnotes Lab</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
</head>
<body>
  <header class="masthead">
    <a class="brand" href="index.php" aria-label="Fieldnotes Lab home"><span class="brand-stamp">F<span>/</span>L</span><span>FIELDNOTES LAB<small>LEARNING SESSION DEMO</small></span></a>
    <span class="masthead-note"><span class="status-dot"></span> OPEN FORM · SAMPLE PROJECT</span>
  </header>

  <main class="page-grid">
    <section class="intro" aria-labelledby="intro-title">
      <p class="eyebrow">WORKSHOP SERIES <span>NO. 04</span></p>
      <h1 id="intro-title">Build systems<br>that <em>reason.</em></h1>
      <p class="intro-copy">A sample sign-up flow for a technical session on agentic AI, retrieval, and reliable model evaluation.</p>
      <div class="session-card">
        <span class="session-index">SESSION / 04</span>
        <h2>From prompt<br>to production</h2>
        <p>Explore how retrieval, tools, and evaluation fit together in useful AI systems.</p>
        <div class="session-tags"><span>AGENTS</span><span>RAG</span><span>EVALUATION</span></div>
      </div>
      <div class="intro-foot"><span>DESIGNED AS A WEB TECHNOLOGY ASSIGNMENT</span><span>01 — 02</span></div>
    </section>

    <section class="form-area" aria-labelledby="form-title">
      <p class="demo-alert" role="note"><strong>Demo only.</strong> Do not enter sensitive details. Submissions are displayed in this response and are not stored or emailed.</p>

      <?php if ($submitted && !$errors): ?>
        <div class="success-mark" role="status"><span>✓</span><div><p class="eyebrow">FORM COMPLETE</p><h2>Thanks, <?= e($data['name']) ?>.</h2><p>Your sample registration details are shown below. Nothing has been saved or sent.</p></div></div>
        <div class="summary-card">
          <div class="summary-heading"><div><p class="eyebrow">REGISTRATION SUMMARY</p><h3><?= e($topics[$data['topic']]) ?></h3></div><span class="summary-code">FN—04</span></div>
          <dl class="summary-list">
            <div><dt>Name</dt><dd><?= e($data['name']) ?></dd></div>
            <div><dt>Email</dt><dd><?= e($data['email']) ?></dd></div>
            <div><dt>Organization</dt><dd><?= $data['organization'] !== '' ? e($data['organization']) : 'Not provided' ?></dd></div>
            <div><dt>Experience</dt><dd><?= e($experienceLevels[$data['experience']]) ?></dd></div>
            <?php if ($data['note'] !== ''): ?><div><dt>Note</dt><dd><?= nl2br(e($data['note'])) ?></dd></div><?php endif; ?>
          </dl>
          <div class="result-actions"><button class="button button-ghost" type="button" onclick="window.print()">Print summary <span aria-hidden="true">↗</span></button><a class="text-link" href="index.php">Start another entry</a></div>
        </div>
      <?php else: ?>
        <?php if ($submitted): ?><div class="error-banner" role="alert"><strong>Please review the form.</strong><span>There are <?= count($errors) ?> field<?= count($errors) === 1 ? '' : 's' ?> to correct.</span></div><?php endif; ?>
        <div class="form-heading"><div><p class="eyebrow">YOUR DETAILS <span>/ 01</span></p><h2 id="form-title">Register interest</h2><p>Complete the fields below to see your formatted submission.</p></div><span class="form-mark">✳</span></div>

        <form method="post" action="index.php" class="registration-form">
          <div class="fields two-col">
            <label class="field">Full name <span class="required">*</span><input name="name" autocomplete="name" maxlength="100" placeholder="Your name" required value="<?= e($data['name']) ?>" <?= isset($errors['name']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['name'])): ?><small class="field-error"><?= e($errors['name']) ?></small><?php endif; ?></label>
            <label class="field">Email address <span class="required">*</span><input name="email" type="email" autocomplete="email" placeholder="you@example.com" required value="<?= e($data['email']) ?>" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?></label>
            <label class="field">Organization <span class="optional">OPTIONAL</span><input name="organization" maxlength="120" placeholder="Company, college, or independent" value="<?= e($data['organization']) ?>"><?php if (isset($errors['organization'])): ?><small class="field-error"><?= e($errors['organization']) ?></small><?php endif; ?></label>
            <label class="field">Experience level <span class="required">*</span><select name="experience" required <?= isset($errors['experience']) ? 'aria-invalid="true"' : '' ?>><option value="">Choose one</option><?php foreach ($experienceLevels as $value => $label): ?><option value="<?= e($value) ?>" <?= $data['experience'] === $value ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><?php if (isset($errors['experience'])): ?><small class="field-error"><?= e($errors['experience']) ?></small><?php endif; ?></label>
            <label class="field full">Topic of interest <span class="required">*</span><select name="topic" required <?= isset($errors['topic']) ? 'aria-invalid="true"' : '' ?>><option value="">Choose a topic</option><?php foreach ($topics as $value => $label): ?><option value="<?= e($value) ?>" <?= $data['topic'] === $value ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><?php if (isset($errors['topic'])): ?><small class="field-error"><?= e($errors['topic']) ?></small><?php endif; ?></label>
            <label class="field full">What would you like to learn? <span class="optional">OPTIONAL</span><textarea name="note" rows="3" maxlength="500" data-note placeholder="Add a short note (up to 500 characters)"><?= e($data['note']) ?></textarea><small class="character-count"><span data-count>0</span> / 500</small><?php if (isset($errors['note'])): ?><small class="field-error"><?= e($errors['note']) ?></small><?php endif; ?></label>
          </div>
          <div class="form-bottom"><p><span>*</span> Required fields</p><button class="button button-submit" type="submit">Submit registration <span aria-hidden="true">↗</span></button></div>
        </form>
        <p class="form-caption">This is a classroom demo. Submitted data is validated and displayed in the response only.</p>
      <?php endif; ?>
    </section>
  </main>
  <footer class="footer"><span>FIELDNOTES LAB <span>·</span> DEMO INTERFACE</span><span>HTML / CSS / JAVASCRIPT / PHP</span></footer>
</body>
</html>
