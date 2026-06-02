<?php
$ROOT_URL = (str_contains($_SERVER['SERVER_NAME'], "localhost")) ? "http://localhost/Glimplay/" : "https://" . $_SERVER['SERVER_NAME'] . "/";
$primary_id = 0;
if (isset($_REQUEST['id'])) {
    $primary_id = $_REQUEST['id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glimplay - Play Free Games Online</title>
    <meta name="description" content="Play 500+ free online games instantly. No downloads, no sign-up required.">
    <link rel="icon" type="image/x-icon" href="<?php echo $ROOT_URL; ?>favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        var ROOT_URL = "<?php echo $ROOT_URL; ?>";
        var gameData = <?php include 'data.json'; ?>;
        var PRIMARY_ID = '<?php echo $primary_id; ?>';
    </script>
    <script>
        window.googletag = window.googletag || { cmd: [] };
        googletag.cmd.push(() => {
            googletag.defineSlot("/22583435288/display_1", [[970, 90], [728, 90], [300, 250]], "banner-ad").addService(googletag.pubads());
            googletag.enableServices();
        });
        let anchorSlot;
        googletag.cmd.push(() => {
            anchorSlot = googletag.defineOutOfPageSlot("/22583435288/ancher_1", document.body.clientWidth <= 500 ? googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR : googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR);
            if (anchorSlot) { anchorSlot.addService(googletag.pubads()); }
            googletag.pubads().enableSingleRequest();
            googletag.enableServices();
        });
    </script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { width: 100%; }
        body { background: #f0f4ff; color: #222; font-family: 'Outfit', sans-serif; }

        /* NAV */
        .site-nav { background: #fff; border-bottom: 1px solid #e0e0e0; position: sticky; top: 0; z-index: 100; }
        .nav-inner { display: flex; align-items: center; height: 52px; padding: 0 16px; gap: 12px; }
        .nav-logo { font-size: 1.1rem; font-weight: 800; color: #1a73e8; text-decoration: none; flex-shrink: 0; }
        .nav-search-wrap { flex: 1; }
        .nav-search-wrap input {
            width: 100%; background: #f1f3f4; border: 1px solid #e0e0e0;
            border-radius: 50px; color: #222; padding: 7px 16px;
            font-size: 0.88rem; outline: none; font-family: 'Outfit', sans-serif;
        }
        .nav-search-wrap input:focus { border-color: #1a73e8; background: #fff; }
        .nav-search-wrap input::placeholder { color: #999; }

        /* ICON STRIP */
        .icon-strip { background: #fff; border-bottom: 1px solid #e0e0e0; padding: 6px 12px; overflow-x: auto; scrollbar-width: none; }
        .icon-strip::-webkit-scrollbar { display: none; }
        .icon-strip-inner { display: flex; gap: 6px; }
        .icon-strip-item { width: 52px; height: 52px; border-radius: 12px; overflow: hidden; flex-shrink: 0; cursor: pointer; transition: transform 0.15s; }
        .icon-strip-item:hover { transform: scale(1.08); }
        .icon-strip-item img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* MAIN LAYOUT — flexbox so columns are only as tall as their content */
        .main-layout { display: flex; align-items: flex-start; gap: 10px; padding: 10px; width: 100%; }

        /* SIDEBAR */
        .sidebar-col { width: 260px; flex-shrink: 0; }
        .sidebar-list { display: flex; flex-direction: column; gap: 6px; }
        .sidebar-card { background: #fff; border-radius: 12px; padding: 9px 11px; display: flex; align-items: center; gap: 10px; cursor: pointer; border: 1.5px solid transparent; transition: box-shadow 0.15s; }
        .sidebar-card:hover { box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .sidebar-card.active { border-color: #1a73e8; box-shadow: 0 2px 10px rgba(26,115,232,0.2); }
        .sidebar-thumb { width: 52px; height: 52px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
        .sidebar-title { font-size: 0.83rem; font-weight: 700; color: #222; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .star-row { color: #fbbc04; font-size: 0.7rem; margin-top: 2px; }
        .star-count { color: #666; font-size: 0.7rem; margin-left: 3px; }

        /* DETAIL PANEL */
        .detail-col { flex: 1; min-width: 0; position: sticky; top: 62px; max-height: calc(100vh - 72px); overflow-y: auto; }
        .detail-panel { background: #fff; border-radius: 12px; padding: 16px; }
        .detail-header { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 14px; }
        .detail-icon { width: 96px; height: 96px; border-radius: 16px; object-fit: cover; flex-shrink: 0; }
        .detail-title { font-size: 1.2rem; font-weight: 800; color: #111; line-height: 1.2; }
        .detail-dev { color: #1a73e8; font-size: 0.8rem; font-weight: 600; margin: 3px 0; }
        .detail-stars { color: #fbbc04; font-size: 0.82rem; }
        .detail-meta-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 12px; }
        .meta-box { border: 1px solid #e8e8e8; border-radius: 10px; padding: 8px 10px; background: #fafafa; }
        .meta-label { font-size: 0.65rem; color: #999; text-transform: uppercase; letter-spacing: 0.03em; }
        .meta-value { font-size: 0.82rem; font-weight: 700; color: #111; margin-top: 2px; }
        .play-btn { background: #1a73e8; color: #fff; border: none; border-radius: 8px; padding: 12px; font-weight: 700; font-size: 0.92rem; cursor: pointer; width: 100%; transition: background 0.15s; margin-bottom: 14px; font-family: 'Outfit', sans-serif; }
        .play-btn:hover { background: #1557b0; }
        .screenshots-title { font-size: 0.9rem; font-weight: 700; color: #111; margin-bottom: 8px; }
        .screenshots-row { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 4px; }
        .screenshots-row::-webkit-scrollbar { height: 3px; }
        .screenshots-row::-webkit-scrollbar-thumb { background: #ddd; border-radius: 4px; }
        .screenshot-img { height: 160px; width: 260px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
        .game-description { margin-top: 16px; padding-top: 16px; border-top: 1px solid #eee; }
        .game-description h3 { font-size: 0.92rem; font-weight: 700; color: #111; margin-bottom: 6px; }
        .game-description p { font-size: 0.83rem; color: #555; line-height: 1.7; margin-bottom: 10px; }
        .game-description ul { padding-left: 18px; }
        .game-description li { font-size: 0.83rem; color: #555; margin-bottom: 4px; }

        /* MOBILE */
        @media (max-width: 768px) {
            .main-layout { flex-direction: column; padding: 8px; gap: 8px; }
            .sidebar-col { width: 100%; }
            .detail-col { position: static; max-height: none; width: 100%; }
            .icon-strip-item { width: 46px; height: 46px; border-radius: 10px; }
            .detail-icon { width: 70px; height: 70px; }
            .detail-title { font-size: 1rem; }
            .detail-meta-grid { grid-template-columns: repeat(2, 1fr); }
            .screenshot-img { height: 130px; width: 200px; }
        }
    </style>
</head>
<body>

    <nav class="site-nav">
        <div class="nav-inner">
            <a href="<?php echo $ROOT_URL; ?>index.php" class="nav-logo">Glimplay</a>
            <div class="nav-search-wrap">
                <input type="text" id="nav-search" placeholder="Search games...">
            </div>
        </div>
    </nav>
