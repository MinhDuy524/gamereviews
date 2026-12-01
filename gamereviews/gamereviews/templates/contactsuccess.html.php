<section class="form-container">
    <div class="empty-state">
        <div style="font-size: 3rem; margin-bottom: 1rem;">&#9989;</div>
        <h2>Message Dispatched Successfully!</h2>
        <div style="display: inline-block; background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); color: #6ee7b7; padding: 4px 14px; border-radius: 999px; font-weight: 700; margin-bottom: 1.5rem;">
            Inquiry Ticket #<?= e($ticketId ?? '101') ?>
        </div>

        <p>Thank you, <strong><?= e($contact['name']) ?></strong>. Your message regarding "<em><?= e($contact['subject']) ?></em>" has been securely delivered to the system administrator's inbox.</p>
        <p>A response will be sent to your email (<code><?= e($contact['email']) ?></code>) within 2 business days.</p>

        <div style="margin-top: 2rem; display: flex; gap: 12px; justify-content: center;">
            <a href="index.php" class="btn btn-primary">Return to Game Reviews</a>
            <a href="contact.php" class="btn btn-secondary">Send Another Message</a>
        </div>
    </div>
</section>
