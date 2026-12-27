<?php
$menu = [
    ['About', 'top-best-seo-company-coimbatore'],
    ['SEO services', 'search-engine-optimization-seo-consultant', [
        ['Local SEO', 'local-seo-services-company'],
        ['Regional SEO', 'multiregional-seo-agency-services-tamilnadu'],
        ['National SEO', 'best-national-seo-agency-south-india'],
        ['International SEO', 'hire-international-seo-specialist-agency-india'],
        ['On-page SEO', 'on-page-seo-optimization-company-south-india'],
        ['Link building', 'link-building-services-chennai-india'],
        ['Technical SEO', 'technical-seo-website-speed-services'],
        ['SEO audits', 'top-seo-audit-agency-india'],
        ['SEO consultant', 'best-seo-consultant-india'],
    ]],
    ['Portfolio', 'organic-seo-portfolio-india'],
    ['Testimonials', 'video-testimonials-organic-seo-services'],
    ['Clientele', 'clientele-the-seo-sepecialist-coimbatore'],
    ['Blog', 'blogs-seo-services-google-ranking'],
    ['Contact', 'best-seo-marketing-company-coimbatore'],
];
?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a class="brand" href="<?= page_url() ?>">
            <img src="<?= asset('images/logo/xcodefix-logo.webp') ?>" width="567" height="125" alt="Xcodefix, the SEO Specialist">
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mainNav">
            <span class="visually-hidden">Menu</span><?= icon('list', 'icon-open') . icon('x', 'icon-close') ?>
        </button>
        <nav class="main-nav" id="mainNav" aria-label="Main">
            <ul>
<?php foreach ($menu as $i => $item): $sub = $item[2] ?? []; ?>
                <li<?= $sub ? ' class="has-sub"' : '' ?>>
                    <a href="<?= page_url($item[1]) ?>"><?= $item[0] ?></a>
<?php if ($sub): ?>
                    <button class="sub-toggle" type="button" aria-expanded="false" aria-controls="subMenu<?= $i ?>"><span class="visually-hidden">Show <?= $item[0] ?></span><?= icon('caret-down') ?></button>
                    <ul class="sub-menu" id="subMenu<?= $i ?>">
<?php foreach ($sub as $s): ?>
                        <li><a href="<?= page_url($s[1]) ?>"><?= $s[0] ?></a></li>
<?php endforeach; ?>
                    </ul>
<?php endif; ?>
                </li>
<?php endforeach; ?>
            </ul>
            <a class="btn-xf btn-outline btn-small" href="<?= page_url('hire-seo-marketing-services-agency') ?>">Free SEO audit</a>
        </nav>
    </div>
</header>
