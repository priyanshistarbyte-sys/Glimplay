		<style>
			footer { background: #1557b0; border-top: 1px solid rgba(255,255,255,0.15); padding: 32px 0 20px; margin-top: 12px; }
			.footer-inner { max-width: 1200px; margin: 0 auto; padding: 0 16px; }
			.footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 32px; margin-bottom: 24px; }
			.footer-brand p { color: rgba(255,255,255,0.7); font-size: 0.84rem; line-height: 1.7; margin-bottom: 16px; }
			.footer-logo { font-size: 1.1rem; font-weight: 800; color: #fff; text-decoration: none; display: block; margin-bottom: 12px; }
			.footer-socials { display: flex; gap: 8px; }
			.footer-socials a { width: 34px; height: 34px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; text-decoration: none; }
			footer h4 { font-size: 0.8rem; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 14px; }
			footer ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
			footer ul li, footer ul li a { color: rgba(255,255,255,0.7); font-size: 0.85rem; text-decoration: none; }
			.footer-bottom { border-top: 1px solid rgba(255,255,255,0.15); padding-top: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
			.footer-bottom p { color: rgba(255,255,255,0.6); font-size: 0.8rem; }
			.footer-bottom-links { display: flex; gap: 16px; }
			.footer-bottom-links a { color: rgba(255,255,255,0.6); font-size: 0.8rem; text-decoration: none; }
			#banner-ad { text-align: center; margin: 12px 0; min-height: 0; }
			@media (max-width: 768px) {
				.footer-grid { grid-template-columns: 1fr 1fr; gap: 24px; }
				#banner-ad { margin: 8px 0; }
			}
			@media (max-width: 480px) {
				.footer-grid { grid-template-columns: 1fr; gap: 20px; }
				.footer-bottom { flex-direction: column; align-items: flex-start; gap: 8px; }
			}
		</style>

		<div id="banner-ad"></div>
		<script>
			googletag.cmd.push(() => { googletag.display("banner-ad"); });
		</script>

		<footer>
			<div class="footer-inner">
				<div class="footer-grid">
					<div class="footer-brand">
						<a href="<?php echo $ROOT_URL; ?>index.php" class="footer-logo">Glimplay</a>
						<p>Your go-to destination for free browser games. Play instantly, no downloads needed.</p>
						<div class="footer-socials">
							<a href="#">📘</a>
							<a href="#">🐦</a>
							<a href="#">📷</a>
						</div>
					</div>
					<div>
						<h4>Navigation</h4>
						<ul>
							<li><a href="<?php echo $ROOT_URL; ?>index.php">Home</a></li>
							<li><a href="<?php echo $ROOT_URL; ?>index.php">Games</a></li>
						</ul>
					</div>
					<div>
						<h4>Legal</h4>
						<ul>
							<li><a href="<?php echo $ROOT_URL; ?>privacy.php">Privacy Policy</a></li>
							<li><a href="<?php echo $ROOT_URL; ?>terms.php">Terms of Service</a></li>
							<li><a href="<?php echo $ROOT_URL; ?>disclaimer.php">Disclaimer</a></li>
						</ul>
					</div>
					<div>
						<h4>Contact</h4>
						<ul>
							<li>📧 support@glimplay.com</li>
							<li>⏰ 24/7 Support</li>
						</ul>
					</div>
				</div>
				<div class="footer-bottom">
					<p>&copy; 2026 Glimplay. All rights reserved.</p>
					<div class="footer-bottom-links">
						<a href="<?php echo $ROOT_URL; ?>privacy.php">Privacy</a>
						<a href="<?php echo $ROOT_URL; ?>terms.php">Terms</a>
						<a href="<?php echo $ROOT_URL; ?>disclaimer.php">Disclaimer</a>
					</div>
				</div>
			</div>
		</footer>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		<!-- <script type="text/javascript" src="<?php echo $ROOT_URL; ?>static/jquery-1.11.1.min.js"></script>
		<script type="text/javascript" src="<?php echo $ROOT_URL; ?>static/validate.js"></script>
		<script type="text/javascript" src="<?php echo $ROOT_URL; ?>static/custom.js"></script> -->
		<script>
			$(document).ready(function() {
				$('#mobile-menu-btn').click(function() {
					$('#mobile-menu').toggleClass('open');
				});

				$('input[placeholder*="Search"]').on('input', function() {
					searchTerm = $(this).val().toLowerCase();
					if (typeof renderGames === 'function') renderGames();
				});

				$('[data-category]').click(function() {
					const category = $(this).data('category');
					$('[data-category]').removeClass('active');
					$(this).addClass('active');
					if (typeof renderGames === 'function') {
						currentCategory = category;
						displayedGames = 12;
						renderGames();
					}
				});
			});
		</script>
		<script>
			googletag.cmd.push(() => { googletag.display(anchorSlot); });
		</script>


	</body>
</html>
