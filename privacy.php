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
    .legal-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 12px; }
    .legal-grid-card { background: #fff; border-radius: 12px; padding: 20px 22px; }
    .legal-grid-card h3 { font-size: 0.9rem; font-weight: 800; color: #1a73e8; margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
    .legal-grid-card p { color: #555; font-size: 0.82rem; line-height: 1.7; }
    .data-item { background: #f8faff; border: 1px solid #e0e8ff; border-radius: 8px; padding: 10px 14px; font-size: 0.82rem; color: #333; display: flex; align-items: center; gap: 8px; }
    .data-item span { color: #1a73e8; }
    .data-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px; }
    .usage-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 8px; margin-top: 14px; }
    .usage-box { background: #f8faff; border-radius: 10px; padding: 16px; text-align: center; }
    .usage-box .icon { font-size: 1.4rem; margin-bottom: 6px; }
    .usage-box .label { font-size: 0.78rem; font-weight: 700; color: #1a73e8; margin-bottom: 2px; }
    .usage-box .desc { font-size: 0.72rem; color: #888; }
    .no-sell { background: #e8f0fe; border: 1px solid #c5d8fd; border-radius: 10px; padding: 12px; text-align: center; margin-bottom: 14px; }
    .no-sell p { color: #1a73e8; font-weight: 700; font-size: 0.88rem; }
    .share-item { background: #f8faff; border: 1px solid #e0e8ff; border-radius: 8px; padding: 12px 16px; display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
    .share-item .check { color: #1a73e8; font-weight: 700; font-size: 1rem; }
    .share-item .stitle { font-size: 0.85rem; font-weight: 700; color: #222; }
    .share-item .sdesc { font-size: 0.78rem; color: #888; }
    @media (max-width: 600px) {
        .legal-grid, .legal-grid-3, .data-grid, .usage-grid { grid-template-columns: 1fr; }
        .legal-hero { flex-direction: column; text-align: center; padding: 20px; }
        .legal-hero-icon { width: 52px; height: 52px; font-size: 1.6rem; }
        .legal-title { font-size: 1.4rem; }
        .legal-card { padding: 18px; }
        .legal-grid-card { padding: 16px; }
        .legal-wrap { padding: 16px 10px 40px; }
        .share-item { padding: 10px 12px; }
    }
</style>

<div class="legal-wrap">

    <div class="legal-hero">
        <div class="legal-hero-icon">🔒</div>
        <div>
            <div class="legal-title">Privacy Policy</div>
            <div class="legal-sub">Your privacy matters — here's exactly how we handle your data.</div>
            <span class="legal-badge">Last Updated: November 2025</span>
        </div>
    </div>

    <div class="legal-card">
        <h2>📂 1. Data Collection</h2>
        <p>When you use Glimplay, we collect only what's needed to enhance your experience:</p>
        <div class="data-grid">
            <div class="data-item"><span>👤</span> Basic account information</div>
            <div class="data-item"><span>📊</span> Gameplay stats & achievements</div>
            <div class="data-item"><span>📱</span> Device & browser details</div>
            <div class="data-item"><span>💬</span> Community interactions</div>
        </div>
    </div>

    <div class="legal-card">
        <h2>🎯 2. Data Usage</h2>
        <p>Your data helps us deliver a seamless and secure gaming journey:</p>
        <div class="usage-grid">
            <div class="usage-box"><div class="icon">🧠</div><div class="label">Personalization</div><div class="desc">Tailored recommendations</div></div>
            <div class="usage-box"><div class="icon">🏅</div><div class="label">Achievements</div><div class="desc">Track progress & rewards</div></div>
            <div class="usage-box"><div class="icon">📢</div><div class="label">Notifications</div><div class="desc">Updates & promotions</div></div>
        </div>
    </div>

    <div class="legal-card">
        <h2>🤝 3. Data Sharing</h2>
        <div class="no-sell"><p>🚫 We never sell your personal data — ever.</p></div>
        <p>We may share limited data only in these cases:</p>
        <div style="margin-top:12px">
            <div class="share-item"><span class="check">✓</span><div><div class="stitle">With Your Permission</div><div class="sdesc">When linking social or external accounts</div></div></div>
            <div class="share-item"><span class="check">✓</span><div><div class="stitle">Trusted Service Providers</div><div class="sdesc">To maintain servers & app performance</div></div></div>
            <div class="share-item"><span class="check">✓</span><div><div class="stitle">Legal Requirements</div><div class="sdesc">When required by law or regulation</div></div></div>
        </div>
    </div>

    <div class="legal-grid-3">
        <div class="legal-grid-card">
            <h3>🔐 4. Security</h3>
            <p>End-to-end encryption, firewalls, and regular audits keep your data safe.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🍪 5. Cookies</h3>
            <p>Cookies enhance gameplay and remember settings. Disable them anytime.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🗂️ 6. Retention</h3>
            <p>Data is kept only as long as needed to support your account and legal obligations.</p>
        </div>
    </div>

    <div class="legal-card">
        <h2>⚖️ 7. Your Rights</h2>
        <div class="data-grid">
            <div class="data-item"><span>📝</span> Access or correct your account info</div>
            <div class="data-item"><span>🗑️</span> Request data or account deletion</div>
            <div class="data-item"><span>📧</span> Unsubscribe from promotional emails</div>
            <div class="data-item"><span>📦</span> Request data export</div>
        </div>
    </div>

    <div class="legal-grid">
        <div class="legal-grid-card">
            <h3>👶 8. Children's Privacy</h3>
            <p>Glimplay is not intended for users under 13. Any such data found is permanently deleted.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🔄 9. Policy Updates</h3>
            <p>We update this policy periodically. Major changes will be clearly announced to all users.</p>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
