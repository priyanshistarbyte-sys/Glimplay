<?php include 'header.php'; ?>

<style>
    .legal-wrap { max-width: 860px; margin: 0 auto; padding: 32px 16px 60px; }
    .legal-hero { background: #fff; border-radius: 16px; padding: 36px 40px; margin-bottom: 16px; display: flex; align-items: center; gap: 24px; }
    .legal-hero-icon { width: 64px; height: 64px; background: #fff8e1; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2rem; flex-shrink: 0; }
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
    @media (max-width: 600px) {
        .legal-grid { grid-template-columns: 1fr; }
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
        <div class="legal-hero-icon">⚠️</div>
        <div>
            <div class="legal-title">Disclaimer</div>
            <div class="legal-sub">Transparency and responsibility in how you use Glimplay.</div>
            <span class="legal-badge">Last Updated: November 2025</span>
        </div>
    </div>

    <div class="legal-card">
        <h2>📋 General Information</h2>
        <p>All content, games, and features provided on <strong>Glimplay</strong> are for entertainment and informational use only. While we aim to ensure accuracy and reliability, we make no guarantees regarding the completeness, performance, or availability of any content, games, or services offered through our platform.</p>
    </div>

    <div class="legal-grid">
        <div class="legal-grid-card">
            <h3>🎮 Game Experience</h3>
            <p>Games are provided "as is." We do not guarantee smooth gameplay, bug-free experiences, or that titles won't be changed or removed without notice.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🔗 External Links</h3>
            <p>Links to external sites are for convenience only. We don't control or endorse third-party content and aren't responsible for their privacy practices or policies.</p>
        </div>
        <div class="legal-grid-card">
            <h3>👤 User Responsibility</h3>
            <p>Your actions on Glimplay are your responsibility. We are not liable for damages, losses, or disputes arising from gameplay or reliance on site information.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🔞 Age Policy</h3>
            <p>Glimplay is intended for users aged 13+. Users under 13 may only access the platform under verified parental consent and supervision.</p>
        </div>
    </div>

    <div class="legal-grid">
        <div class="legal-grid-card">
            <h3>💼 No Professional Endorsement</h3>
            <p>All information is for entertainment and educational purposes only. It should not be treated as legal, financial, or professional advice. Actions taken based on this content are at your own risk.</p>
        </div>
        <div class="legal-grid-card">
            <h3>🔄 Policy Updates</h3>
            <p>This Disclaimer may be updated periodically to reflect platform changes or legal requirements. Continued use of Glimplay signifies acceptance of any revisions.</p>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
