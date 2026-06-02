<?php include 'header.php'; ?>

<style>
    .legal-wrap { max-width: 860px; margin: 0 auto; padding: 32px 16px 60px; }
    .legal-hero { background: #fff; border-radius: 16px; padding: 36px 40px; margin-bottom: 16px; display: flex; align-items: center; gap: 24px; }
    .legal-hero-icon { width: 64px; height: 64px; background: #e8f0fe; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2rem; flex-shrink: 0; }
    .legal-title { font-size: 1.8rem; font-weight: 900; color: #111; }
    .legal-sub { color: #666; font-size: 0.88rem; margin-top: 4px; }
    .legal-badge { display: inline-block; background: #e8f0fe; color: #1a73e8; font-size: 0.72rem; font-weight: 700; padding: 3px 12px; border-radius: 50px; margin-top: 8px; }
    .legal-card { background: #fff; border-radius: 12px; padding: 24px 28px; margin-bottom: 12px; }
    .legal-card h2 { font-size: 1rem; font-weight: 800; color: #1a73e8; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
    .legal-card p { color: #555; font-size: 0.88rem; line-height: 1.75; }
    .legal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
    .legal-grid-card { background: #fff; border-radius: 12px; padding: 20px 22px; }
    .legal-grid-card h3 { font-size: 0.9rem; font-weight: 800; color: #1a73e8; margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
    .legal-grid-card p { color: #555; font-size: 0.82rem; line-height: 1.7; }
    .prohibited-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px; }
    .prohibited-item { background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 14px; font-size: 0.82rem; color: #333; display: flex; align-items: center; gap: 8px; }
    .prohibited-item span { color: #ef4444; font-weight: 700; }
    @media (max-width: 600px) {
        .legal-grid, .prohibited-grid { grid-template-columns: 1fr; }
        .legal-hero { flex-direction: column; text-align: center; padding: 20px; }
        .legal-hero-icon { width: 52px; height: 52px; font-size: 1.6rem; }
        .legal-title { font-size: 1.4rem; }
        .legal-card { padding: 18px; }
        .legal-grid-card { padding: 16px; }
        .legal-wrap { padding: 16px 10px 40px; }
    }
</style>

<div class="legal-wrap">

    <div class="legal-hero">
        <div class="legal-hero-icon">📋</div>
        <div>
            <div class="legal-title">Terms & Conditions</div>
            <div class="legal-sub">Everything you need to know about using Glimplay safely and fairly.</div>
            <span class="legal-badge">Last Updated: December 2025</span>
        </div>
    </div>

    <div class="legal-card">
        <h2>✅ 1. Agreement to Terms</h2>
        <p>By accessing or using <strong>Glimplay</strong>, you acknowledge that you've read, understood, and agreed to follow these Terms and our Privacy Policy. If you do not agree, please stop using our services immediately.</p>
    </div>

    <div class="legal-card">
        <h2>👤 2. Player Accounts</h2>
        <p>Certain features require an account. You're responsible for protecting your login details and all activities performed through your account. Please report any unauthorized access right away.</p>
    </div>

    <div class="legal-card">
        <h2>⚖️ 3. Fair & Acceptable Use</h2>
        <p>To maintain a safe and enjoyable space, you agree not to engage in any prohibited activity, including:</p>
        <div class="prohibited-grid">
            <div class="prohibited-item"><span>✗</span> Breaking local or international laws</div>
            <div class="prohibited-item"><span>✗</span> Harassing or threatening other players</div>
            <div class="prohibited-item"><span>✗</span> Using exploits, cheats, or hacks</div>
            <div class="prohibited-item"><span>✗</span> Uploading harmful or illegal content</div>
        </div>
    </div>

    <div class="legal-card">
        <h2>🎮 4. Gameplay & Fair Play</h2>
        <p>Players must follow each game's rules and maintain fairness at all times. Cheating, exploiting bugs, or manipulating outcomes will result in suspension or a permanent account ban.</p>
    </div>

    <div class="legal-card">
        <h2>🏆 5. Tournaments & Rewards</h2>
        <p>Tournaments may have additional rules and eligibility criteria. Prizes are awarded based on fair play and verified results. We reserve the right to revoke rewards if foul play is detected.</p>
    </div>

    <div class="legal-card">
        <h2>©️ 6. Intellectual Property</h2>
        <p>All visuals, code, trademarks, and assets on <strong>Glimplay</strong> belong to the platform or its licensors. You may not copy, redistribute, or modify content without our written consent.</p>
    </div>

    <div class="legal-grid">
        <div class="legal-grid-card">
            <h3>⚠️ 7. Disclaimer</h3>
            <p>Our platform is provided "as is." We don't guarantee uninterrupted access, error-free gameplay, or specific performance outcomes.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🛡️ 8. Liability</h3>
            <p>Glimplay is not liable for any losses or damages arising from your use of the platform, including downtime or data loss.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🚫 9. Account Suspension</h3>
            <p>We may suspend or terminate accounts for violations, abuse, or harmful activity. Severe cases may lead to permanent bans.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🔄 10. Policy Updates</h3>
            <p>We may update these Terms periodically. Continued use of our platform means you accept the latest version.</p>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
