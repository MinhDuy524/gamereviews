<section class="form-container">
    <div class="form-header">
        <h1>Contact Platform Administrator</h1>
        <p>Have questions about review guidelines, platform feedback, or need account support? Send a message directly to our administrative team.</p>
    </div>

    <!-- Clear guidance notice -->
    <div class="batch-action-bar" style="background: rgba(99, 102, 241, 0.12); border-color: rgba(99, 102, 241, 0.4); color: #c7d2fe; margin-bottom: 1.5rem;">
        <span>&#8505;&#65039; <strong>Looking to publish a game critique?</strong> This form is for sending private support messages to the administrator. To publish or submit a game review to the homepage, please click <strong>+ Submit Review</strong> in the top menu!</span>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <p><strong>Please fix the errors below:</strong></p>
            <ul style="margin-left: 20px; margin-top: 6px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="contact.php" method="POST" class="app-form" novalidate>
        <div class="form-group">
            <label for="name">Your Full Name: <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="<?= e($contact['name'] ?? '') ?>" required placeholder="e.g. Alex Mercer">
        </div>

        <div class="form-group">
            <label for="email">Your Email Address: <span class="required">*</span></label>
            <input type="email" id="email" name="email" value="<?= e($contact['email'] ?? '') ?>" required placeholder="e.g. alex@gamereviews.local">
            <small class="form-help">Administrator will reply directly to this email address.</small>
        </div>

        <div class="form-group">
            <label for="subject">Inquiry Subject: <span class="required">*</span></label>
            <input type="text" id="subject" name="subject" value="<?= e($contact['subject'] ?? '') ?>" required placeholder="e.g. Question regarding review scoring criteria">
        </div>

        <div class="form-group">
            <label for="message">Message Content: <span class="required">*</span></label>
            <textarea id="message" name="message" rows="6" required placeholder="Type your inquiry, feedback, or question for the administrator here..."><?= e($contact['message'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">&#9993; Send Message to Admin</button>
            <a href="index.php" class="btn btn-secondary btn-lg">Back to Reviews</a>
        </div>
    </form>
</section>
