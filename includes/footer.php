<?php
$footer_links = [
    ['Company', 'butterfly', [
        ['Home', ''],
        ['About us', 'top-best-seo-company-coimbatore'],
        ['Industries', 'organic-seo-services-industries'],
        ['FAQ', 'how-to-choose-seo-agency-services'],
        ['Blog', 'blogs-seo-services-google-ranking'],
        ['Contact us', 'best-seo-marketing-company-coimbatore'],
    ]],
    ['Reach', 'target', [
        ['Local SEO', 'local-seo-services-company'],
        ['Regional SEO', 'multiregional-seo-agency-services-tamilnadu'],
        ['National SEO', 'best-national-seo-agency-south-india'],
        ['International SEO', 'hire-international-seo-specialist-agency-india'],
        ['SEO audits', 'top-seo-audit-agency-india'],
        ['SEO consultant', 'best-seo-consultant-india'],
    ]],
    ['Website', 'wrench', [
        ['On-page SEO', 'on-page-seo-optimization-company-south-india'],
        ['Technical SEO', 'technical-seo-website-speed-services'],
        ['Link building', 'link-building-services-chennai-india'],
        ['Content writing', 'website-content-writer-agency'],
    ]],
    ['Work and tools', 'briefcase', [
        ['SEO portfolio', 'organic-seo-portfolio-india'],
        ['Website portfolio', 'seo-friendly-website-design-portfolio'],
        ['Our clientele', 'clientele-the-seo-sepecialist-coimbatore'],
        ['Video testimonials', 'video-testimonials-organic-seo-services'],
        ['Rank and rent', 'rank-rent-seo-lead-genration'],
        ['Review response', 'google-business-profile-review-response'],
        ['Free SEO tools', 'seo-tools/'],
    ]],
];
$social = [
    ['LinkedIn', 'linkedin-logo', 'https://in.linkedin.com/company/xcodefix'],
    ['YouTube', 'youtube-logo', 'https://www.youtube.com/@xcodefix'],
    ['Instagram', 'instagram-logo', 'https://www.instagram.com/xcodefix/'],
    ['Facebook', 'facebook-logo', 'https://www.facebook.com/xcodefix/'],
    ['X', 'x-logo', 'https://x.com/xcodefix'],
    ['Pinterest', 'pinterest-logo', 'https://in.pinterest.com/xcodefix/'],
];
$countries = [
    'US' => 'united-states', 'Canada' => 'canada', 'Sri Lanka' => 'sri-lanka', 'Australia' => 'australia', 'Germany' => 'germany',
    'Malaysia' => 'malaysia', 'New Zealand' => 'new-zealand', 'Philippines' => 'philippines', 'UAE' => 'uae', 'Qatar' => 'qatar',
    'Saudi Arabia' => 'saudi-arabia', 'Kuwait' => 'kuwait', 'United Kingdom' => 'united-kingdom', 'South Africa' => 'south-africa',
    'Oman' => 'oman', 'Bahrain' => 'bahrain', 'Kenya' => 'kenya', 'Singapore' => 'singapore', 'India' => 'india', 'Nigeria' => 'nigeria',
    'Ireland' => 'ireland', 'Ghana' => 'ghana', 'Peru' => 'peru', 'Bangladesh' => 'bangladesh', 'Vietnam' => 'vietnam',
    'Finland' => 'finland', 'Colombia' => 'colombia', 'Morocco' => 'morocco', 'Thailand' => 'thailand', 'Indonesia' => 'indonesia',
    'Zambia' => 'zambia', 'Nepal' => 'nepal',
];
$legal = ['Terms' => 'terms-conditions', 'Privacy' => 'privacy-policy', 'Cancellation' => 'cancellation-policy', 'Refunds' => 'refund-policy', 'Pricing policy' => 'pricing-policy'];
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="<?= asset('images/logo/xcodefix-logo.webp') ?>" width="567" height="125" alt="Xcodefix, the SEO Specialist" loading="lazy">
                <address>
                    Xcodefix Private Limited<br>
                    No. 198, 2nd floor, VKV Complex, Nehru Street, Ram Nagar, Coimbatore 641009, Tamil Nadu
                    <a href="mailto:info@xcodefix.com">info@xcodefix.com</a>
                    <a href="tel:+919865236003">+91 98652 36003</a>
                </address>
                <ul class="social">
<?php foreach ($social as $s): ?>
                    <li><a href="<?= $s[2] ?>" target="_blank" rel="noopener"><span class="visually-hidden">Xcodefix on <?= $s[0] ?></span><?= icon($s[1]) ?></a></li>
<?php endforeach; ?>
                </ul>
            </div>
<?php foreach ($footer_links as $col): ?>
            <nav aria-label="<?= $col[0] ?>">
                <p class="footer-title"><?= icon($col[1]) . $col[0] ?></p>
                <ul>
<?php foreach ($col[2] as $l): ?>
                    <li><a href="<?= page_url($l[1]) ?>"><?= $l[0] ?></a></li>
<?php endforeach; ?>
                </ul>
            </nav>
<?php endforeach; ?>
        </div>
        <details class="country-pages">
            <summary><?= icon('globe-hemisphere-east') ?>Browse country pages <?= icon('caret-down', 'caret') ?></summary>
            <ul>
<?php foreach ($countries as $name => $slug): ?>
                <li><a href="<?= page_url($slug . '/') ?>"><?= $name ?></a></li>
<?php endforeach; ?>
            </ul>
        </details>
    </div>
    <img class="footer-letters" src="<?= asset('images/home/xcodefix-3d-letters-1440.webp') ?>"
         srcset="<?= asset('images/home/xcodefix-3d-letters-768.webp') ?> 768w, <?= asset('images/home/xcodefix-3d-letters-1440.webp') ?> 1440w, <?= asset('images/home/xcodefix-3d-letters-2304.webp') ?> 2304w"
         sizes="(min-width: 90rem) 90rem, 100vw" width="1440" height="420" alt="" loading="lazy" decoding="async">
    <div class="container footer-bottom">
        <p>© 2010–<?= date('Y') ?> Xcodefix Private Limited. All rights reserved.</p>
        <ul>
<?php foreach ($legal as $name => $slug): ?>
            <li><a href="<?= page_url($slug) ?>"><?= $name ?></a></li>
<?php endforeach; ?>
        </ul>
    </div>
</footer>

<script src="<?= asset('js/aos.min.js') ?>" defer></script>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
