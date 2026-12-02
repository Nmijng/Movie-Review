<h2>Contact Administrator</h2>
<p>Send a message or feedback to the system administrator.</p>

<?php if (!empty($error)): ?>
    <div class="errors">
        <p><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div style="padding: 1em; background: #dcfce7; border: 1px solid #22c55e; color: #15803d; margin-bottom: 1em; border-radius: 4px;">
        <p><strong>Thank you!</strong> Your message has been sent to the system administrator.</p>
    </div>
<?php else: ?>
    <form action="contact.php" method="post">
        <label for="name">Your Name: *</label>
        <input type="text" name="name" id="name" required value="<?=htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8')?>">

        <label for="email">Your Email: *</label>
        <input type="email" name="email" id="email" required value="<?=htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8')?>">

        <label for="subject">Subject:</label>
        <input type="text" name="subject" id="subject" value="<?=htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8')?>">

        <label for="message">Message: *</label>
        <textarea name="message" id="message" rows="5" cols="40" required><?=htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8')?></textarea>

        <input type="submit" value="Send Message">
    </form>
<?php endif; ?>
