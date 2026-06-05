<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/site.php';

$ok = false; $errors = []; $old = ['name'=>'','email'=>'','phone'=>'','party_size'=>'2','res_date'=>'','res_time'=>'','notes'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) { $old[$k] = trim($_POST[$k] ?? ''); }

    if ($old['name'] === '')                                   $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))     $errors[] = 'Please enter a valid email.';
    if ($old['phone'] === '')                                  $errors[] = 'Please enter a phone number.';
    $party = (int)$old['party_size'];
    if ($party < 1 || $party > (int)$BIZ['max_party'])         $errors[] = 'Party size must be between 1 and ' . $BIZ['max_party'] . '.';
    if (!strtotime($old['res_date']) || $old['res_date'] < date('Y-m-d')) $errors[] = 'Please choose a valid future date.';
    if ($old['res_time'] === '')                               $errors[] = 'Please choose a time.';
    if (!$pdo)                                                 $errors[] = 'Booking is temporarily unavailable. Please call us.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("INSERT INTO reservations (name,email,phone,party_size,res_date,res_time,notes) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$old['name'],$old['email'],$old['phone'],$party,$old['res_date'],$old['res_time'],$old['notes']]);
            $ok = true;
            $old = array_map(fn($v)=>'', $old); $old['party_size']='2';
        } catch (PDOException $ex) {
            $errors[] = 'Something went wrong saving your booking. Please try again.';
        }
    }
}

$page = 'reservations'; $page_title = 'Reservations';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="wrap">
        <p class="eyebrow">Join us</p>
        <h1>Reserve a Table</h1>
        <p>Tell us when, and we'll have everything ready.</p>
    </div>
</section>

<section class="section wrap" style="max-width:720px">
    <?php if ($ok): ?>
        <div class="alert alert-ok">Thank you — your reservation request has been received. We'll confirm by email or phone shortly.</div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert alert-err"><?= implode('<br>', array_map('e', $errors)) ?></div>
    <?php endif; ?>

    <form method="post" action="reservations.php" class="reveal">
        <div class="form-grid">
            <div class="field">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>
            </div>
            <div class="field">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="<?= e($old['phone']) ?>" required>
            </div>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>
        </div>
        <div class="form-grid">
            <div class="field">
                <label for="res_date">Date</label>
                <input type="date" id="res_date" name="res_date" min="<?= date('Y-m-d') ?>" value="<?= e($old['res_date']) ?>" required>
            </div>
            <div class="field">
                <label for="res_time">Time</label>
                <input type="time" id="res_time" name="res_time" value="<?= e($old['res_time']) ?>" required>
            </div>
        </div>
        <div class="field">
            <label for="party_size">Party size</label>
            <select id="party_size" name="party_size">
                <?php for ($i = 1; $i <= (int)$BIZ['max_party']; $i++): ?>
                    <option value="<?= $i ?>" <?= (string)$i === $old['party_size'] ? 'selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'guest' : 'guests' ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="field">
            <label for="notes">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Allergies, special occasion, seating preference…"><?= e($old['notes']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Request reservation</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
