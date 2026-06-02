<?php include 'header.php'; ?>

<!-- ICON STRIP -->
<div class="icon-strip" id="icon-strip">
    <div class="icon-strip-inner" id="icon-strip-inner">
        <!-- filled by JS -->
    </div>
</div>

<!-- MAIN LAYOUT -->
<div class="main-layout">

    <!-- SIDEBAR -->
    <div class="sidebar-col">
        <div class="sidebar-list" id="sidebar-list">
            <!-- filled by JS -->
        </div>
        <div style="text-align:center;margin-top:12px">
            <button id="load-more" style="background:#fff;border:none;border-radius:8px;padding:10px 32px;font-weight:600;color:#1a73e8;cursor:pointer;font-size:0.88rem">Load More</button>
        </div>
    </div>

    <!-- DETAIL PANEL -->
    <div class="detail-col">
        <div class="detail-panel" id="detail-panel">
            <div style="color:#888;text-align:center;padding:60px 0">Select a game to see details</div>
        </div>
    </div>

</div>

<script>
    let games = [];
    let displayedGames = 8;
    let searchTerm = '';
    let selectedGame = null;

    function loadGames() {
        games = gameData.map((g, i) => ({
            id: i,
            title: g.name.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()),
            category: g.category,
            image: ROOT_URL + g.img,
            rating: (3.5 + (i * 7 % 15) / 10).toFixed(1),
            url: ROOT_URL + g.url
        }));
        renderIconStrip();
        renderSidebar();
        if (games.length > 0) showDetail(games[0]);
    }

    function stars(r) {
        const full = Math.round(r);
        return '★'.repeat(full) + '☆'.repeat(5 - full);
    }

    function renderIconStrip() {
        const inner = document.getElementById('icon-strip-inner');
        inner.innerHTML = games.slice(0, 39).map(g => `
            <div class="icon-strip-item" onclick="showDetail(games[${g.id}])">
                <img src="${g.image}" alt="${g.title}" onerror="this.src='data:image/svg+xml,<svg xmlns=\\'http://www.w3.org/2000/svg\\' width=\\'80\\' height=\\'80\\'><rect fill=\\'%231a73e8\\' width=\\'80\\' height=\\'80\\'/></svg>'">
            </div>
        `).join('');
    }

    function renderSidebar() {
        const list = document.getElementById('sidebar-list');
        const filtered = games.filter(g =>
            searchTerm === '' || g.title.toLowerCase().includes(searchTerm)
        ).slice(0, displayedGames);

        list.innerHTML = filtered.map(g => `
            <div class="sidebar-card ${selectedGame && selectedGame.id === g.id ? 'active' : ''}" onclick="showDetail(games[${g.id}])">
                <img class="sidebar-thumb" src="${g.image}" alt="${g.title}" onerror="this.style.background='#1a73e8'">
                <div style="min-width:0">
                    <div class="sidebar-title">${g.title}</div>
                    <div class="star-row">${stars(g.rating)}<span class="star-count">${g.rating}</span></div>
                </div>
            </div>
        `).join('');
    }

    function showDetail(game) {
        selectedGame = game;
        renderSidebar();
        const panel = document.getElementById('detail-panel');
        panel.innerHTML = `
            <div class="detail-header">
                <img class="detail-icon" src="${game.image}" alt="${game.title}" onerror="this.style.background='#1a73e8'">
                <div style="min-width:0;flex:1">
                    <div class="detail-title">${game.title}</div>
                    <div class="detail-dev">GLIMPLAY</div>
                    <div class="detail-stars">${stars(game.rating)} <span style="color:#666;font-size:0.82rem">${game.rating} &nbsp;·&nbsp; ${game.category.split(',')[0]}</span></div>
                    <div style="margin-top:10px;display:flex;gap:8px">
                        <button class="play-btn" style="width:auto;padding:10px 28px;margin-bottom:0" onclick="window.open('${game.url}','_blank')">▶ Play Now</button>
                    </div>
                </div>
            </div>
            <div class="detail-meta-grid">
                <div class="meta-box"><div class="meta-label">Category</div><div class="meta-value">${game.category.split(',')[0]}</div></div>
                <div class="meta-box"><div class="meta-label">Content Rating</div><div class="meta-value">Everyone</div></div>
                <div class="meta-box"><div class="meta-label">Platform</div><div class="meta-value">Browser</div></div>
                <div class="meta-box"><div class="meta-label">Price</div><div class="meta-value">Free</div></div>
            </div>
            <div style="margin-bottom:14px;padding:12px;background:#f8f9fa;border-radius:10px;font-size:0.85rem;color:#444;line-height:1.6">
                Enjoy <strong>${game.title}</strong> — a fun browser game in the <em>${game.category.split(',')[0]}</em> category. No download needed, play instantly for free!
            </div>
            <div>
                <div class="screenshots-title">Screenshots</div>
                <div class="screenshots-row">
                    <img class="screenshot-img" src="${game.image}" alt="screenshot">
                    <img class="screenshot-img" src="${game.image}" alt="screenshot" style="filter:hue-rotate(30deg)">
                    <img class="screenshot-img" src="${game.image}" alt="screenshot" style="filter:hue-rotate(60deg)">
                </div>
            </div>
            <div class="game-description">
                <h3>About ${game.title}</h3>
                <p>
                    Play ${game.title} online for free. Challenge yourself,
                    improve your skills and enjoy endless entertainment directly
                    in your browser without downloading anything.
                </p>

                <h3>Features</h3>
                <ul>
                    <li>Free to play</li>
                    <li>No download required</li>
                    <li>Works on desktop and mobile</li>
                    <li>Instant gameplay</li>
                </ul>
            </div>
        `;
        // scroll detail panel into view on mobile
        if (window.innerWidth <= 768) {
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadGames();

        document.getElementById('load-more').addEventListener('click', function() {
            displayedGames += 10;
            renderSidebar();
        });

        // search
        const navSearch = document.getElementById('nav-search');
        if (navSearch) navSearch.addEventListener('input', function() {
            searchTerm = this.value.toLowerCase();
            displayedGames = 8;
            renderSidebar();
        });
    });
</script>

<!-- ABOUT US SECTION -->
<style>
    /* HERO BANNER */
    .about-hero { background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%); padding: 56px 16px; text-align: center; margin-top: 0; }
    .about-hero h1 { font-size: 2.2rem; font-weight: 900; color: #fff; font-family: 'Outfit', sans-serif; margin-bottom: 14px; }
    .about-hero p { font-size: 1rem; color: rgba(255,255,255,0.85); max-width: 600px; margin: 0 auto 28px; line-height: 1.8; font-family: 'Outfit', sans-serif; }
    .about-hero-stats { display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; }
    .hero-stat { text-align: center; }
    .hero-stat-num { font-size: 2rem; font-weight: 900; color: #fff; font-family: 'Outfit', sans-serif; line-height: 1; }
    .hero-stat-label { font-size: 0.78rem; color: rgba(255,255,255,0.75); margin-top: 4px; font-family: 'Outfit', sans-serif; text-transform: uppercase; letter-spacing: 0.05em; }

    /* FEATURES GRID */
    .about-features-section { background: #fff; padding: 48px 16px; }
    .section-label { text-align: center; margin-bottom: 32px; }
    .section-label span { display: inline-block; background: #e8f0fe; color: #1a73e8; font-size: 0.72rem; font-weight: 700; padding: 4px 12px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 10px; }
    .section-label h2 { font-size: 1.6rem; font-weight: 800; color: #111; font-family: 'Outfit', sans-serif; }
    .features-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; max-width: 1100px; margin: 0 auto; }
    .feat-card { background: #f8f9ff; border: 1px solid #e8eeff; border-radius: 14px; padding: 22px 18px; text-align: center; }
    .feat-icon { font-size: 2rem; margin-bottom: 12px; }
    .feat-title { font-size: 0.92rem; font-weight: 700; color: #111; margin-bottom: 6px; font-family: 'Outfit', sans-serif; }
    .feat-desc { font-size: 0.78rem; color: #666; line-height: 1.6; font-family: 'Outfit', sans-serif; }

    /* MISSION */
    .about-mission { background: #f0f4ff; padding: 48px 16px; }
    .mission-inner { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; }
    .mission-text h2 { font-size: 1.5rem; font-weight: 800; color: #111; font-family: 'Outfit', sans-serif; margin-bottom: 14px; }
    .mission-text p { font-size: 0.9rem; color: #555; line-height: 1.9; margin-bottom: 14px; font-family: 'Outfit', sans-serif; }
    .mission-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .mission-list li { display: flex; align-items: flex-start; gap: 10px; font-size: 0.88rem; color: #444; font-family: 'Outfit', sans-serif; line-height: 1.5; }
    .mission-list li::before { content: '✓'; background: #1a73e8; color: #fff; font-size: 0.65rem; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px; }
    .mission-visual { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .mission-card { background: #fff; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 12px rgba(26,115,232,0.08); }
    .mission-card-icon { font-size: 1.8rem; margin-bottom: 8px; }
    .mission-card-title { font-size: 0.85rem; font-weight: 700; color: #111; font-family: 'Outfit', sans-serif; }
    .mission-card-val { font-size: 1.4rem; font-weight: 900; color: #1a73e8; font-family: 'Outfit', sans-serif; margin-top: 4px; }

    /* CATEGORIES */
    .about-categories { background: #fff; padding: 48px 16px; }
    .categories-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; max-width: 1100px; margin: 0 auto; }
    .cat-chip { background: #f0f4ff; border: 1px solid #d0dcff; border-radius: 50px; padding: 10px 14px; text-align: center; font-size: 0.8rem; font-weight: 600; color: #1a73e8; font-family: 'Outfit', sans-serif; cursor: default; }
    .cat-chip span { display: block; font-size: 1.2rem; margin-bottom: 4px; }

    /* HOW IT WORKS */
    .about-how { background: #f0f4ff; padding: 48px 16px; }
    .steps-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; max-width: 1100px; margin: 0 auto; position: relative; }
    .step-card { background: #fff; border-radius: 14px; padding: 24px 18px; text-align: center; position: relative; }
    .step-num { width: 36px; height: 36px; background: #1a73e8; color: #fff; border-radius: 50%; font-size: 0.9rem; font-weight: 800; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-family: 'Outfit', sans-serif; }
    .step-icon { font-size: 1.8rem; margin-bottom: 10px; }
    .step-title { font-size: 0.9rem; font-weight: 700; color: #111; margin-bottom: 6px; font-family: 'Outfit', sans-serif; }
    .step-desc { font-size: 0.78rem; color: #666; line-height: 1.6; font-family: 'Outfit', sans-serif; }

    /* FAQ */
    .about-faq { background: #fff; padding: 48px 16px; }
    .faq-list { max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px; }
    .faq-item { border: 1px solid #e8e8e8; border-radius: 12px; overflow: hidden; }
    .faq-q { padding: 16px 18px; font-size: 0.9rem; font-weight: 700; color: #111; font-family: 'Outfit', sans-serif; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: #fafafa; }
    .faq-q::after { content: '+'; font-size: 1.2rem; color: #1a73e8; font-weight: 400; }
    .faq-a { padding: 14px 18px; font-size: 0.85rem; color: #555; line-height: 1.8; font-family: 'Outfit', sans-serif; border-top: 1px solid #f0f0f0; }

    /* CTA */
    .about-cta { background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%); padding: 48px 16px; text-align: center; }
    .about-cta h2 { font-size: 1.8rem; font-weight: 900; color: #fff; font-family: 'Outfit', sans-serif; margin-bottom: 12px; }
    .about-cta p { font-size: 0.95rem; color: rgba(255,255,255,0.85); margin-bottom: 24px; font-family: 'Outfit', sans-serif; }
    .cta-btn { display: inline-block; background: #fff; color: #1a73e8; font-size: 0.95rem; font-weight: 800; padding: 14px 36px; border-radius: 50px; text-decoration: none; font-family: 'Outfit', sans-serif; transition: transform 0.15s; }
    .cta-btn:hover { transform: scale(1.04); }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .features-grid { grid-template-columns: repeat(2, 1fr); }
        .categories-grid { grid-template-columns: repeat(3, 1fr); }
        .steps-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .about-hero h1 { font-size: 1.6rem; }
        .about-hero-stats { gap: 24px; }
        .hero-stat-num { font-size: 1.5rem; }
        .mission-inner { grid-template-columns: 1fr; gap: 28px; }
        .section-label h2 { font-size: 1.3rem; }
    }
    @media (max-width: 480px) {
        .features-grid { grid-template-columns: 1fr; }
        .categories-grid { grid-template-columns: repeat(2, 1fr); }
        .steps-row { grid-template-columns: 1fr; }
        .mission-visual { grid-template-columns: 1fr 1fr; }
        .about-cta h2 { font-size: 1.4rem; }
    }
</style>

<!-- HERO BANNER -->
<div class="about-hero">
    <h1>Welcome to Glimplay 🎮</h1>
    <p>The ultimate free browser gaming platform. Hundreds of games, and endless fun — available on any device, anytime.</p>
    <div class="about-hero-stats">
        <div class="hero-stat"><div class="hero-stat-num">500+</div><div class="hero-stat-label">Free Games</div></div>
        <div class="hero-stat"><div class="hero-stat-num">50+</div><div class="hero-stat-label">Categories</div></div>
        <!-- <div class="hero-stat"><div class="hero-stat-num">0</div><div class="hero-stat-label">Downloads</div></div> -->
        <div class="hero-stat"><div class="hero-stat-num">24/7</div><div class="hero-stat-label">Always Online</div></div>
        <div class="hero-stat"><div class="hero-stat-num">100%</div><div class="hero-stat-label">Free to Play</div></div>
    </div>
</div>

<!-- FEATURES -->
<div class="about-features-section">
    <div class="section-label">
        <span>Why Glimplay</span>
        <h2>Everything You Need in One Place</h2>
    </div>
    <div class="features-grid">
        <div class="feat-card"><div class="feat-icon">⚡</div><div class="feat-title">Instant Play</div><div class="feat-desc">No installs, no waiting. Click a game and start playing in seconds.</div></div>
        <div class="feat-card"><div class="feat-icon">📱</div><div class="feat-title">All Devices</div><div class="feat-desc">Fully optimized for desktop, tablet, and mobile browsers.</div></div>
        <div class="feat-card"><div class="feat-icon">🆓</div><div class="feat-title">Always Free</div><div class="feat-desc">Every single game on Glimplay is 100% free — no hidden costs.</div></div>
        <div class="feat-card"><div class="feat-icon">🔒</div><div class="feat-title">No Sign-Up</div><div class="feat-desc">No account needed. Jump straight into the fun anonymously.</div></div>
        <div class="feat-card"><div class="feat-icon">🎯</div><div class="feat-title">Curated Library</div><div class="feat-desc">Hand-picked games across dozens of genres for all ages.</div></div>
        <div class="feat-card"><div class="feat-icon">🔄</div><div class="feat-title">Always Updated</div><div class="feat-desc">New games added regularly so there's always something fresh.</div></div>
        <div class="feat-card"><div class="feat-icon">🌍</div><div class="feat-title">Global Access</div><div class="feat-desc">Available worldwide with fast load times from any location.</div></div>
        <div class="feat-card"><div class="feat-icon">👨‍👩‍👧</div><div class="feat-title">Family Friendly</div><div class="feat-desc">Safe content suitable for players of all ages and skill levels.</div></div>
    </div>
</div>

<!-- MISSION -->
<div class="about-mission">
    <div class="mission-inner">
        <div class="mission-text">
            <div class="section-label" style="text-align:left;margin-bottom:20px">
                <span>Our Mission</span>
                <h2>Making Gaming Accessible to Everyone</h2>
            </div>
            <p>At Glimplay, we believe great games should be available to everyone — regardless of device, budget, or technical know-how. That's why we built a platform where you can discover and play amazing browser games with a single click.</p>
            <p>We carefully curate our game library to ensure quality, variety, and fun. From action-packed adventures to relaxing puzzles, there's something for every type of player.</p>
            <ul class="mission-list">
                <li>Works on any modern browser and device</li>
                <li>New games added every week</li>
                <li>Safe and family-friendly content</li>
                <li>Completely free with no paywalls</li>
                <li>Fast loading with optimized performance</li>
            </ul>
        </div>
        <div class="mission-visual">
            <div class="mission-card"><div class="mission-card-icon">🎮</div><div class="mission-card-title">Games Available</div><div class="mission-card-val">500+</div></div>
            <div class="mission-card"><div class="mission-card-icon">🏆</div><div class="mission-card-title">Top Rated</div><div class="mission-card-val">4.8★</div></div>
            <div class="mission-card"><div class="mission-card-icon">🌐</div><div class="mission-card-title">Countries</div><div class="mission-card-val">150+</div></div>
            <div class="mission-card"><div class="mission-card-icon">😊</div><div class="mission-card-title">Happy Players</div><div class="mission-card-val">1M+</div></div>
        </div>
    </div>
</div>

<!-- CATEGORIES -->
<div class="about-categories">
    <div class="section-label">
        <span>Game Categories</span>
        <h2>Something for Every Player</h2>
    </div>
    <div class="categories-grid">
        <div class="cat-chip"><span>🏃</span>Action</div>
        <div class="cat-chip"><span>🧩</span>Puzzle</div>
        <div class="cat-chip"><span>🏎️</span>Racing</div>
        <div class="cat-chip"><span>⚽</span>Sports</div>
        <div class="cat-chip"><span>🔫</span>Shooter</div>
        <div class="cat-chip"><span>🃏</span>Card</div>
        <div class="cat-chip"><span>🗺️</span>Adventure</div>
        <div class="cat-chip"><span>🧠</span>Strategy</div>
        <div class="cat-chip"><span>👾</span>Arcade</div>
        <div class="cat-chip"><span>🎯</span>Skill</div>
        <div class="cat-chip"><span>🍬</span>Casual</div>
        <div class="cat-chip"><span>🎲</span>Board</div>
    </div>
</div>

<!-- HOW IT WORKS -->
<div class="about-how">
    <div class="section-label">
        <span>How It Works</span>
        <h2>Start Playing in 3 Simple Steps</h2>
    </div>
    <div class="steps-row">
        <div class="step-card"><div class="step-num">1</div><div class="step-icon">🔍</div><div class="step-title">Browse Games</div><div class="step-desc">Explore our library of 500+ free games. Search by name or browse by category.</div></div>
        <div class="step-card"><div class="step-num">2</div><div class="step-icon">👆</div><div class="step-title">Pick a Game</div><div class="step-desc">Click on any game to see details, screenshots, and ratings.</div></div>
        <div class="step-card"><div class="step-num">3</div><div class="step-icon">▶️</div><div class="step-title">Hit Play</div><div class="step-desc">Press Play Now and the game launches instantly in your browser.</div></div>
        <div class="step-card"><div class="step-num">4</div><div class="step-icon">🏆</div><div class="step-title">Enjoy &amp; Repeat</div><div class="step-desc">Beat your high score, try new games, and come back for more every day.</div></div>
    </div>
</div>

<!-- FAQ -->
<div class="about-faq">
    <div class="section-label">
        <span>FAQ</span>
        <h2>Frequently Asked Questions</h2>
    </div>
    <div class="faq-list">
        <div class="faq-item"><div class="faq-q">Is Glimplay completely free?</div><div class="faq-a">Yes! Every game on Glimplay is 100% free to play. There are no subscriptions, no in-app purchases, and no hidden fees of any kind.</div></div>
        <div class="faq-item"><div class="faq-q">Do I need to create an account?</div><div class="faq-a">No account is required. Simply visit Glimplay, pick a game, and start playing immediately. We respect your privacy.</div></div>
        <div class="faq-item"><div class="faq-q">Do the games work on mobile?</div><div class="faq-a">Yes! All games on Glimplay are optimized to work on smartphones and tablets as well as desktop computers.</div></div>
        <div class="faq-item"><div class="faq-q">How often are new games added?</div><div class="faq-a">We add new games regularly to keep the library fresh and exciting. Check back often to discover the latest additions.</div></div>
        <div class="faq-item"><div class="faq-q">Are the games safe for kids?</div><div class="faq-a">Absolutely. All games are reviewed for family-friendly content and are suitable for players of all ages.</div></div>
        <div class="faq-item"><div class="faq-q">Do I need to download anything?</div><div class="faq-a">Never. All games run directly in your web browser — no downloads, plugins, or installations required.</div></div>
    </div>
</div>



<?php include 'footer.php'; ?>
