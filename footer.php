<footer><div class="wrap">
<div class="footer-cta"><div><h2><?php esc_html_e('Ready to give your members a voice?','townhall-blog'); ?></h2>
<p><?php esc_html_e('Try the live demo, download TownHall for your own domain, or explore the open-source project on GitHub.','townhall-blog'); ?></p></div>
<div class="footer-actions"><a class="btn" href="https://townhall.software/demo">&#9654; <?php esc_html_e('View Demo','townhall-blog'); ?></a>
<a class="btn amber" href="#" data-open="#downloadModal"><?php esc_html_e('Download TownHall','townhall-blog'); ?></a></div></div>
<div class="foot">
<div class="footer-brand"><a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/app-logo-footer.svg'); ?>" alt="TownHall" style="height:52px" loading="lazy"></a>
<p><?php esc_html_e('Petitions, voting, meetings, forums, projects and member profiles — in one governance home for member organizations.','townhall-blog'); ?></p>
<div class="footer-contact"><a href="tel:+15615382403">&#9742; (561) 538-2403</a><span><?php esc_html_e('Questions about TownHall? Call us.','townhall-blog'); ?></span></div></div>
<?php foreach([['footer-explore','Explore'],['footer-help','Get Help'],['footer-start','Get Started']] as $m): ?>
<nav aria-label="<?php echo esc_attr($m[1]); ?>"><h3><?php echo esc_html($m[1]); ?></h3>
<?php if(has_nav_menu($m[0])): wp_nav_menu(['theme_location'=>$m[0],'container'=>false]); else: ?><ul>
<li><a href="https://townhall.software/">Home</a></li><li><a href="https://townhall.software/features">Features</a></li>
<li><a href="https://townhall.software/support">Support &amp; User Guide</a></li><li><a href="<?php echo esc_url(home_url('/')); ?>">Blog</a></li>
<li><a href="https://github.com/OfficialTownHall/TownHall" target="_blank" rel="noreferrer">GitHub Repository</a></li></ul><?php endif; ?></nav>
<?php endforeach; ?>
</div>
<div class="footer-bottom"><div class="footer-legal"><span>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?> &middot; TownHall</span>
<a href="tel:+15615382403">&#9742; (561) 538-2403</a></div>
<div class="social" aria-label="Social media">
<a href="https://facebook.com/OfficialTownHall" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
<a href="https://linkedin.com/company/officialtownhall" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
<a href="https://www.youtube.com/@OfficialTownHallApp" target="_blank" rel="noopener noreferrer" aria-label="YouTube">&#9654;</a>
<a href="https://www.reddit.com/user/OfficialTownHall/" target="_blank" rel="noopener noreferrer" aria-label="Reddit">r/</a>
<a href="https://github.com/OfficialTownHall/TownHall" target="_blank" rel="noopener noreferrer" aria-label="GitHub">GH</a></div></div>
</div></footer>
<div class="modal" id="downloadModal" role="dialog" aria-modal="true" aria-labelledby="downloadTitle"><div class="modal-box"><div class="dl-head"><div class="eyebrow">TownHall Governance Software</div><h2 id="downloadTitle">Download TownHall</h2><p>Bring democratic decision-making to your member organization — petitions, voting, meetings, forums, projects and member profiles in one governance home.</p><button class="x" type="button" aria-label="Close">&#10005;</button></div><div class="dl-body"><ul class="dl-points"><li>Graphical installation wizard</li><li>Installs on your own domain</li><li>No port or command line needed</li><li>Optional demo data included</li></ul><div class="dl-options"><article class="dl-option featured"><h3>Download the ZIP</h3><p>Get the complete TownHall app with its MySQL database setup, ready to upload to your hosting and install with the wizard.</p><a class="btn amber" href="https://townhall.software/townhall-nextjs.zip" download>Download ZIP</a></article><article class="dl-option"><h3>Visit GitHub</h3><p>Explore the TownHall source code, follow development and download the latest version from the official repository.</p><a class="btn ghost" href="https://github.com/OfficialTownHall/TownHall" target="_blank" rel="noreferrer">Visit GitHub Repo</a></article></div><p class="dl-note">Requires Node.js 18.18+ and a MySQL 8 or MariaDB 10.4+ database. Your members, votes and data stay on your own domain.</p></div></div></div>
<?php wp_footer(); ?></body></html>
