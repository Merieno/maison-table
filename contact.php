<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/site.php';

$ok = false; $errors = []; $old = ['name'=>'','email'=>'','subject'=>'','body'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) { $old[$k] = trim($_POST[$k] ?? ''); }
    if ($old['name'] === '')                               $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if ($old['body'] === '')                               $errors[] = 'Please enter a message.';
    if (!$pdo)                                             $errors[] = 'Messaging is temporarily unavailable. Please email us directly.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name,email,subject,body) VALUES (?,?,?,?)");
            $stmt->execute([$old['name'],$old['email'],$old['subject'],$old['body']]);
            $ok = true; $old = array_map(fn($v)=>'', $old);
        } catch (PDOException $ex) {
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}

$page = 'contact'; $page_title = 'Contact';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="wrap">
        <p class="eyebrow">Get in touch</p>
        <h1>Contact</h1>
        <p>Questions, private events, or press — we'd love to hear from you.</p>
    </div>
</section>

<section class="section wrap">
    <div class="split" style="align-items:start">
        <div class="reveal">
            <h2 style="font-size:2rem;margin-bottom:1.5rem">Find us</h2>
            <p style="color:var(--bone-dim);margin-bottom:.4rem"><?= e($BIZ['address']) ?></p>
            <p style="color:var(--bone-dim);margin-bottom:1.4rem"><?= e($BIZ['city']) ?></p>
            <p style="margin-bottom:.4rem"><a href="tel:<?= e(preg_replace('/[^+\d]/','',$BIZ['phone'])) ?>" style="color:var(--gold)"><?= e($BIZ['phone']) ?></a></p>
            <p style="margin-bottom:1.8rem"><a href="mailto:<?= e($BIZ['email']) ?>" style="color:var(--gold)"><?= e($BIZ['email']) ?></a></p>

            <h5 style="font-size:.74rem;letter-spacing:.18em;text-transform:uppercase;color:var(--gold);margin-bottom:1rem">Hours</h5>
            <div class="foot-hours">
                <?php foreach ($BIZ['hours'] as $day => $time): ?>
                    <span style="color:var(--muted)"><?= e($day) ?></span><span style="color:var(--bone-dim)"><?= e($time) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="reveal">
            <h2 style="font-size:2rem;margin-bottom:1.5rem">Send a message</h2>
            <?php if ($ok): ?><div class="alert alert-ok">Thanks — your message has been sent. We'll reply soon.</div><?php endif; ?>
            <?php if ($errors): ?><div class="alert alert-err"><?= implode('<br>', array_map('e',$errors)) ?></div><?php endif; ?>
            <form method="post" action="contact.php">
                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>
                </div>
                <div class="field">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" value="<?= e($old['subject']) ?>">
                </div>
                <div class="field">
                    <label for="body">Message</label>
                    <textarea id="body" name="body" rows="5" required><?= e($old['body']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send message</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
