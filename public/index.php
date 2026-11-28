<?php
declare(strict_types=1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function field(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = field('name');
    $email = field('email');
    $message = field('message');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
       $errors['name'] = 'Error: Name must be between 2 and 60 characters.';    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Error: Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Error: Message must be between 10 and 1000 characters.';
    }

    if (empty($errors)) {
        header('Location: success.php', true, 303);
        exit;
    }
}

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php" novalidate>
    <p>
      <label>Name
        <input type="text" name="name" value="<?= e($name) ?>">
      </label>
      <?php if (isset($errors['name'])): ?>
        <br><span style="color:red"><?= e($errors['name']) ?></span>
      <?php endif; ?>
    </p>

    <p>
      <label>Email
        <input type="email" name="email" value="<?= e($email) ?>">
      </label>
      <?php if (isset($errors['email'])): ?>
        <br><span style="color:red"><?= e($errors['email']) ?></span>
      <?php endif; ?>
    </p>

    <p>
      <label>Message
        <textarea name="message"><?= e($message) ?></textarea>
      </label>
      <?php if (isset($errors['message'])): ?>
        <br><span style="color:red"><?= e($errors['message']) ?></span>
      <?php endif; ?>
    </p>

    <button type="submit">Send</button>
  </form>
</body>
</html>
