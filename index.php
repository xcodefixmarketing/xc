<?php
require __DIR__ . '/includes/config.php';

$page = [
    'title'        => 'SEO Company in Coimbatore | Xcodefix, the SEO Specialist',
    'description'  => 'Xcodefix is an SEO company in Coimbatore. We help businesses get found in search engines and AI answers with SEO, AEO and GEO. Talk to an SEO expert.',
    'canonical'    => 'https://www.xcodefix.com/',
    'og_image'     => 'https://www.xcodefix.com/assets/images/home/xcodefix-seo-specialist-share.jpg',
    'og_image_alt' => 'The Xcodefix mascot standing on the word FOUND in large red letters',
    'css'          => ['main.css'],
];
$hero   = 'images/home/xcodefix-seo-mascot-found-';
$hero_d = asset($hero . '1024.webp') . ' 1024w, ' . asset($hero . '1440.webp') . ' 1440w, ' . asset($hero . '2304.webp') . ' 2304w';
$hero_m = asset($hero . 'mobile-480.webp') . ' 480w, ' . asset($hero . 'mobile-780.webp') . ' 780w, ' . asset($hero . 'mobile-1170.webp') . ' 1170w';
$sizes_d = '(min-width: 90rem) 90rem, 100vw';
$page['preload'] = '    <link rel="preload" as="image" type="image/webp" media="(max-width: 767px)" imagesrcset="' . $hero_m . '" imagesizes="100vw" fetchpriority="high">' . "\n"
    . '    <link rel="preload" as="image" type="image/webp" media="(min-width: 768px)" imagesrcset="' . $hero_d . '" imagesizes="' . $sizes_d . '" fetchpriority="high">';

/* ---------- Page content ---------- */
$stats = [
    [16, '16+', 'years of SEO experience', 'years-of-experience'],
    [265, '265+', 'SEO projects', 'seo-projects'],
    [85000, '85,000+', 'ranked keywords', 'ranked-keywords'],
    [375000, '375,000+', 'leads generated', 'leads-generated'],
];
$pillars = [
    ['SEO', 'Search Engine Optimization', 'Helps search engines crawl, understand and rank your pages for the searches your customers make.', 'See our SEO services', 'search-engine-optimization-seo-consultant', 'services/seo-audit'],
    ['AEO', 'Answer Engine Optimization', 'Shapes your content so featured snippets and AI Overviews can lift a clear, correct answer from it.', 'AEO and featured snippets', 'aeo-vs-featured-snippets', 'home/answer-engine-optimization'],
    ['GEO', 'Generative Engine Optimization', 'Builds the facts, mentions and depth that AI tools draw on when they write a response.', 'SEO vs GEO, explained', 'geo-vs-seo-differences', 'home/generative-search'],
];
$services = [
    ['Local SEO', 'Be seen by customers searching near you.', 'local-seo', 'local-seo-services-company'],
    ['Regional SEO', 'Cover several cities or states.', 'regional-seo', 'multiregional-seo-agency-services-tamilnadu'],
    ['National SEO', 'Compete for searches across the country.', 'national-seo', 'best-national-seo-agency-south-india'],
    ['International SEO', 'Reach other countries and languages.', 'international-seo', 'hire-international-seo-specialist-agency-india'],
    ['On-page SEO', 'Titles, headings and content that match searches.', 'on-page-seo', 'on-page-seo-optimization-company-south-india'],
    ['Technical SEO', 'Faster pages that are easy to crawl.', 'technical-seo', 'technical-seo-website-speed-services'],
    ['Link building', 'Relevant links that build authority.', 'link-building', 'link-building-services-chennai-india'],
    ['Content writing', 'Pages and articles that answer real questions.', 'content-writing', 'website-content-writer-agency'],
    ['SEO audits', 'Know what to fix, and what to fix first.', 'seo-audit', 'top-seo-audit-agency-india'],
    ['SEO consultant', 'Talk strategy with a specialist.', 'seo-consultant', 'best-seo-consultant-india'],
];
// Google positions as listed on the SEO portfolio page. Recheck them before launch.
$portfolio = [
    ['Sweden', 'Baby garment manufacturer in Sweden', 'Hitway Impex, Tirupur', 'white'],
    ['San Francisco', 'Indian wedding decor in San Francisco', 'Dazzling Streaks Events, California', 'red'],
    ['New York', 'Online Telugu classes in New York', 'Mitrin Language School, Chennai', 'grey'],
    ['London', 'Online Kannada courses in London', 'Mitrin Language School, Chennai', 'white'],
    ['Tamilnadu', 'AAC blocks manufacturer in Tamilnadu', 'LiCON Building Solutions, Dharmapuri', 'red'],
    ['Chennai', 'Multimodal freight forwarding in Chennai', 'Glottis Logistics, Chennai', 'white'],
];
// file, alt, width, height, then left %, top % and width % on the ball picture
$clients = [
    ['vims-hospitals', 'VIMS Hospitals', 288, 150, 14.26, 79.49, 7.99],
    ['glottis', 'Glottis', 160, 126, 26.17, 79.49, 6.5],
    ['licon', 'LiCON', 386, 118, 38.09, 79.49, 8.75],
    ['cizeron', 'Cizeron', 350, 92, 50, 79.49, 8.75],
    ['chennai-neuroscience-foundation', 'Chennai Neuroscience Foundation', 356, 68, 61.91, 79.49, 8.75],
    ['sivaspeaks', 'Sivaspeaks', 346, 82, 73.83, 79.49, 8.75],
    ['pembroke-stays', 'Pembroke Stays', 292, 152, 85.74, 79.49, 8],
    ['adissia-developers', 'Adissia Developers', 318, 124, 20.22, 64.47, 8.75],
    ['maurya-consulting', 'Maurya Consulting', 334, 120, 32.13, 64.47, 8.75],
    ['techno-tackle', 'Techno Tackle Software Solutions', 360, 94, 44.04, 64.47, 8.75],
    ['navo-hosting', 'Navo Hosting', 380, 92, 55.96, 64.47, 8.75],
    ['anjappar', 'Anjappar', 254, 170, 67.87, 64.47, 7.05],
    ['ascentforce', 'Ascentforce', 350, 76, 79.78, 64.47, 8.75],
    ['aachi-business-school', 'Aachi Business School', 298, 106, 26.17, 49.53, 8.75],
    ['verity', 'Verity House of Recovery', 286, 122, 73.83, 49.53, 8.75],
];
$industries = [
    ['Dental clinics', 'tooth', 'seo-dental-clinic-dentist-india'],
    ['Textile companies', 't-shirt', 'seo-services-textile-companies'],
    ['Education', 'graduation-cap', 'top-seo-agency-education-institutions'],
    ['E-commerce', 'shopping-cart', 'top-ecommerce-seo-company'],
    ['Compressors', 'fan', 'top-seo-agency-compressor-manufacturers'],
    ['Logistics', 'truck', 'seo-agency-services-logistic-companies'],
    ['IAS coaching', 'chalkboard-teacher', 'seo-services-ias-academy-coaching'],
    ['Overseas education', 'airplane-tilt', 'overseas-education-seo-consultancy'],
    ['Real estate', 'buildings', 'real-estate-seo-chennai'],
    ['Construction', 'crane-tower', 'construction-company-seo-agency-india'],
    ['Roofing', 'house-line', 'best-seo-services-roofing-companies'],
    ['Solar energy', 'solar-panel', 'seo-services-solar-energy-companies'],
    ['CA, CS and CMA', 'calculator', 'seo-services-ca-academy-coimbatore'],
];
// YouTube id, image, name, role
$videos = [
    ['4LiJOAmgglc', 'natarajan-m-glottis', 'Natarajan M', 'Vice President, Glottis'],
    ['wfWXup-gDF0', 'venkatesh-kk-vims-hospitals', 'Venkatesh K K', 'General Manager, VIMS Hospitals'],
    ['FfmiDqlnSos', 'sivakumar-palaniappan-sivaspeaks', 'Sivakumar Palaniappan', 'Trainer and coach, Sivaspeaks'],
    ['GztMaDCI83Q', 'srinivasan-durai-licon', 'Srinivasan Durai', 'Director, LiCON'],
    ['SEFT3p94UmI', 'as-gowrishankar-navo-hosting', 'A. S. Gowrishankar', 'Founder, Navo Hosting'],
];
$articles = [
    ['Why Your Site Isn’t Showing Up in AI Search Results', '2026-09-17', 'ai-search-robot', 'why-site-not-showing-ai-overviews', 'grey'],
    ['How to Get Featured in Google AI Overviews', '2026-09-15', 'generative-search', 'google-ai-overview-seo-guide', 'white'],
    ['Answer Engine Optimization vs Featured Snippets Explained', '2026-09-04', 'answer-bubbles', 'aeo-vs-featured-snippets', 'red'],
    ['SEO vs GEO: Key Differences Every Business Knows', '2026-07-29', 'seo-vs-geo-butterfly', 'geo-vs-seo-differences', 'white'],
];
$faqs = [
    ['What is the difference between SEO, AEO and GEO?', 'SEO helps your pages rank. AEO helps your content supply the direct answer. GEO helps AI tools understand your business. We plan them together.'],
    ['Can you guarantee a number-one ranking?', 'No, and no agency can. Search engines and AI tools decide what they show. We can show you past work and explain our plan before you decide.'],
    ['How long does an SEO audit take?', 'A full audit generally takes two to four weeks. It depends on the size, age and structure of your website.'],
    ['Do I still need SEO if my customers use AI assistants?', 'Yes. Many AI answers draw on pages found through search. A clear, trusted site helps with both.'],
    ['Should I choose local, regional, national or international SEO?', 'It depends on where you can serve customers. A single clinic usually needs local SEO. A manufacturer that exports may need international SEO.'],
    ['What do you need from me to get started?', 'Your website address, and a short note about what you sell and who you want to reach.'],
];

include __DIR__ . '/includes/head.php';
?>
<body class="page-home">
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main">

    <!-- Banner -->
    <section class="hero" aria-labelledby="hero-title">
        <h1 id="hero-title">Wherever people search, be <span class="visually-hidden">found</span></h1>
        <picture>
            <source media="(max-width: 767px)" type="image/webp" srcset="<?= $hero_m ?>" sizes="100vw" width="1170" height="1079">
            <img src="<?= asset($hero . '1440.webp') ?>" srcset="<?= $hero_d ?>" sizes="<?= $sizes_d ?>" width="1440" height="900"
                 alt="The Xcodefix mascot, a boy with red and grey butterfly wings, standing on the word FOUND" fetchpriority="high">
        </picture>
        <div class="hero-text">
            <p>Xcodefix is the SEO specialist for search engines and AI answers.</p>
            <a class="btn-xf" href="#contact">Talk to an SEO expert</a>
            <a class="btn-xf btn-outline" href="<?= page_url('organic-seo-portfolio-india') ?>">See our portfolio</a>
        </div>
    </section>

    <!-- Statistics -->
    <section class="stats" aria-labelledby="stats-title">
        <div class="container">
            <h2 class="sec-title" id="stats-title">What we have built, <strong>one search at a time</strong></h2>
            <ul class="stats-list">
<?php foreach ($stats as $n => $s): ?>
                <li><div data-aos="fade-up" data-aos-delay="<?= $n * 100 ?>">
                    <img src="<?= asset('images/home/' . $s[3] . '.webp') ?>" width="104" height="104" alt="" loading="lazy" decoding="async">
                    <b class="count-up" data-count="<?= $s[0] ?>"><?= $s[1] ?></b>
                    <span><?= $s[2] ?></span>
                </div></li>
<?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- SEO, AEO and GEO -->
    <section class="pillars" aria-labelledby="pillars-title">
        <div class="container">
            <h2 class="sec-title text-center" id="pillars-title">SEO, AEO and GEO <strong>work as one</strong></h2>
            <p class="sec-lead text-center">Each one overlaps the next, so we plan all three together.</p>
        </div>
        <div class="pillars-row">
<?php foreach ($pillars as $n => $p): ?>
            <article class="pillar pillar-<?= strtolower($p[0]) ?>">
                <div data-aos="zoom-in" data-aos-delay="<?= $n * 120 ?>">
                    <img src="<?= asset('images/' . $p[5] . '.webp') ?>" width="128" height="128" alt="" loading="lazy" decoding="async">
                    <h3><?= $p[0] ?> <small><?= $p[1] ?></small></h3>
                    <p><?= $p[2] ?></p>
                    <a class="text-link" href="<?= page_url($p[4]) ?>"><?= $p[3] . icon('arrow-right') ?></a>
                </div>
            </article>
<?php endforeach; ?>
        </div>
    </section>

    <!-- Services -->
    <section class="services" id="services" aria-labelledby="services-title">
        <div class="container">
            <div class="sec-head">
                <h2 class="sec-title" id="services-title">Ten keys to <strong>better search</strong></h2>
                <p>Choose where you want to be seen, then what your website needs to get there.</p>
            </div>
            <ul class="keys">
<?php foreach ($services as $n => $s): ?>
                <li data-aos="fade-up" data-aos-delay="<?= $n % 5 * 70 ?>">
                    <a href="<?= page_url($s[3]) ?>">
                        <span class="key-cap"><img src="<?= asset('images/services/' . $s[2] . '.webp') ?>" width="148" height="148" alt="" loading="lazy" decoding="async"></span>
                        <h3><?= $s[0] ?></h3>
                        <p><?= $s[1] ?></p>
                    </a>
                </li>
<?php endforeach; ?>
            </ul>
            <a class="space-key" href="<?= page_url('hire-seo-marketing-services-agency') ?>"><span><?= icon('gauge') ?>Get a free SEO audit</span></a>
        </div>
    </section>

    <!-- Portfolio -->
    <section class="portfolio" id="portfolio" aria-labelledby="portfolio-title">
        <div class="container">
            <h2 class="sec-title text-center" id="portfolio-title">Our clients rise to <strong>number one</strong></h2>
            <p class="sec-lead text-center">Google positions as listed in our SEO portfolio. Rankings change over time.</p>
            <ul class="balloons">
<?php foreach ($portfolio as $n => $p): ?>
                <li><div data-aos="fade-up" data-aos-duration="1100" data-aos-delay="<?= $n * 90 ?>">
                    <img src="<?= asset('images/home/number-one-balloon-' . $p[3] . '.webp') ?>" width="428" height="708" alt="Position 1" loading="lazy" decoding="async">
                    <h3><?= $p[0] ?></h3>
                    <p class="query"><?= $p[1] ?></p>
                    <p><?= $p[2] ?></p>
                </div></li>
<?php endforeach; ?>
            </ul>
            <p class="text-center"><a class="text-link" href="<?= page_url('organic-seo-portfolio-india') ?>">Open the full portfolio<?= icon('arrow-right') ?></a></p>
        </div>
    </section>

    <!-- Clientele -->
    <section class="clients" id="clientele" aria-labelledby="clients-title">
        <div class="container sec-head">
            <h2 class="sec-title" id="clients-title">A few of our <strong>happy clients</strong></h2>
            <div>
                <p>Hospitals, schools, builders, logistics firms and many more.</p>
                <a class="text-link" href="<?= page_url('clientele-the-seo-sepecialist-coimbatore') ?>">See our full clientele<?= icon('arrow-right') ?></a>
            </div>
        </div>
        <div class="pyramid">
            <picture>
                <source media="(max-width: 767px)" type="image/webp" srcset="<?= asset('images/home/xcodefix-mascot-400.webp') ?> 400w, <?= asset('images/home/xcodefix-mascot-780.webp') ?> 780w" sizes="17rem" width="780" height="869">
                <img src="<?= asset('images/home/client-logo-pyramid-1440.webp') ?>" srcset="<?= asset('images/home/client-logo-pyramid-768.webp') ?> 768w, <?= asset('images/home/client-logo-pyramid-1440.webp') ?> 1440w, <?= asset('images/home/client-logo-pyramid-2304.webp') ?> 2304w"
                     sizes="<?= $sizes_d ?>" width="1440" height="960" alt="" loading="lazy" decoding="async">
            </picture>
            <ul>
<?php foreach ($clients as $c): ?>
                <li style="--x:<?= $c[4] ?>%;--y:<?= $c[5] ?>%;--w:<?= $c[6] ?>%"><img src="<?= asset('images/clients/' . $c[0] . '.webp') ?>" width="<?= $c[2] ?>" height="<?= $c[3] ?>" alt="<?= $c[1] ?>" loading="lazy" decoding="async"></li>
<?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- Industries -->
    <section class="industries" id="industries" aria-labelledby="industries-title">
        <div class="container">
            <div class="fan">
                <div class="fan-title">
                    <h2 id="industries-title">Industries <strong>we know</strong></h2>
                    <p>Each one has its own SEO page.</p>
                </div>
                <ul>
<?php $count = count($industries); foreach ($industries as $n => $i): $angle = round((($n + .5) / $count - .5) * 180, 2); ?>
                    <li class="<?= $n % 2 ? 'long' : 'short' ?><?= $angle >= 0 ? ' flip' : '' ?><?= $n === intdiv($count, 2) ? ' centre' : '' ?>" style="--a:<?= $angle ?>deg"><a href="<?= page_url($i[2]) ?>"><?= icon($i[1] . '-duotone') ?><span><?= $i[0] ?></span></a></li>
<?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- Why Xcodefix -->
    <section class="why" id="why" aria-labelledby="why-title">
        <div class="container">
            <h2 class="sec-title text-center" id="why-title">Why businesses <strong>choose Xcodefix</strong></h2>
<?php
$mascot = fn(string $sizes) => '<img src="' . asset('images/home/xcodefix-mascot-780.webp') . '" srcset="' . asset('images/home/xcodefix-mascot-400.webp') . ' 400w, ' . asset('images/home/xcodefix-mascot-780.webp') . ' 780w, ' . asset('images/home/xcodefix-mascot-1200.webp') . ' 1200w" sizes="' . $sizes . '" width="780" height="869" alt="" loading="lazy" decoding="async">';
?>
            <div class="comic">
                <article class="panel panel-wide" data-aos="fade-up">
                    <?= $mascot('(min-width: 992px) 24rem, 60vw') ?>

                    <div class="bubble"><h3>SEO is our speciality</h3><p>We are an SEO company in Coimbatore. We have worked on organic search since 2010, and it leads every project we take on.</p></div>
                </article>
                <article class="panel panel-close" data-aos="fade-up" data-aos-delay="100">
                    <?= $mascot('(min-width: 992px) 54rem, 150vw') ?>

                    <div class="bubble"><h3>Your plan starts with your business</h3><p>We look at your goals, customers and market first.</p></div>
                </article>
                <article class="panel panel-rays" data-aos="fade-up">
                    <?= $mascot('(min-width: 992px) 22rem, 60vw') ?>

                    <div class="bubble"><h3>We adapt as search changes</h3><p>Google updates and AI answers keep moving. So does our work.</p></div>
                </article>
                <article class="panel panel-wide panel-mirror" data-aos="fade-up" data-aos-delay="100">
                    <?= $mascot('(min-width: 992px) 24rem, 60vw') ?>

                    <div class="bubble"><h3>Clients speak for us on camera</h3><p>More than 40 client videos are on our testimonials page.</p></div>
                </article>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials" id="testimonials" aria-labelledby="testimonials-title">
        <h2 class="visually-hidden" id="testimonials-title">What our clients say</h2>
        <blockquote class="container">
            <p>“They know their stuff <strong>much better</strong> than any other agency.”</p>
            <footer class="visually-hidden">Sivakumar Palaniappan, Trainer and coach, Sivaspeaks</footer>
        </blockquote>
        <ul class="videos" tabindex="0" aria-label="Client videos">
<?php foreach ($videos as $n => $v): $main = $n === 2; ?>
            <li class="video<?= $main ? ' video-main' : (abs($n - 2) === 1 ? ' video-mid' : '') ?>">
                <a href="https://www.youtube.com/watch?v=<?= $v[0] ?>" data-video="<?= $v[0] ?>" data-title="<?= e($v[2] . ', ' . $v[3]) ?>" target="_blank" rel="noopener">
                    <span class="video-frame"><img src="<?= asset('images/testimonials/' . $v[1] . '.webp') ?>" width="<?= $main ? 744 : 480 ?>" height="<?= $main ? 930 : 600 ?>" alt="" loading="lazy" decoding="async"><i><?= icon('play-fill') ?></i></span>
                    <span class="visually-hidden">Watch the video from</span>
                    <b><?= $v[2] ?></b>
                    <span><?= $v[3] ?></span>
                </a>
            </li>
<?php endforeach; ?>
        </ul>
        <p class="text-center"><a class="text-link" href="<?= page_url('video-testimonials-organic-seo-services') ?>">Watch more client videos<?= icon('arrow-right') ?></a></p>
    </section>

    <!-- Blog -->
    <section class="blog" id="blog" aria-labelledby="blog-title">
        <div class="container">
            <div class="sec-head">
                <h2 class="sec-title" id="blog-title">Pick up a <strong>good read</strong></h2>
                <a class="btn-xf btn-outline" href="<?= page_url('blogs-seo-services-google-ranking') ?>"><?= icon('books') ?>Read all articles</a>
            </div>
            <div class="covers">
<?php foreach ($articles as $n => $a): ?>
                <article class="cover cover-<?= $a[4] ?>" data-aos="fade-up" data-aos-delay="<?= $n * 90 ?>">
                    <time datetime="<?= $a[1] ?>"><?= date('j M Y', strtotime($a[1])) ?></time>
                    <img src="<?= asset('images/home/' . $a[2] . '.webp') ?>" width="480" height="480" alt="" loading="lazy" decoding="async">
                    <h3><a href="<?= page_url($a[3]) ?>"><?= $a[0] ?></a></h3>
                </article>
<?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq" id="faq" aria-labelledby="faq-title">
        <div class="container">
            <h2 class="sec-title text-center" id="faq-title">Ask us <strong>anything about search</strong></h2>
            <div class="faq-grid">
                <img src="<?= asset('images/home/seo-question-mark-1040.webp') ?>" srcset="<?= asset('images/home/seo-question-mark-520.webp') ?> 520w, <?= asset('images/home/seo-question-mark-1040.webp') ?> 1040w"
                     sizes="(min-width: 1200px) 42rem, 18rem" width="1040" height="1232" alt="" loading="lazy" decoding="async">
<?php foreach (array_chunk($faqs, 3) as $side): ?>
                <div class="faq-col">
<?php foreach ($side as $n => $f): ?>
                    <div data-aos="fade-up" data-aos-delay="<?= $n * 80 ?>"><h3><?= $f[0] ?></h3><p><?= $f[1] ?></p></div>
<?php endforeach; ?>
                </div>
<?php endforeach; ?>
            </div>
            <p class="text-center"><a class="btn-xf" href="#contact"><?= icon('paper-plane-tilt-fill') ?>Ask your own question</a></p>
        </div>
    </section>

    <!-- Enquiry -->
    <section class="enquiry" id="contact" aria-labelledby="contact-title">
        <div class="container">
            <div class="postcard" data-aos="fade-up">
                <!-- Field names and the form address match the live contact form, so the current mail script can read them. -->
                <form class="postcard-inner" id="contact_form" method="post" action="xcode-liam-func-new-1">
                    <div class="postcard-message">
                        <h2 id="contact-title">What do you want <strong>to be found for?</strong></h2>
                        <p>Send us a postcard about your business. An SEO expert will get in touch to talk through your options.</p>
                        <div class="field">
                            <label for="msagers">Your message</label>
                            <textarea id="msagers" name="msagers" rows="4" minlength="5" maxlength="1000" required></textarea>
                        </div>
                        <button class="btn-xf" type="submit" name="timbus-emoh"><?= icon('paper-plane-tilt-fill') ?>Talk to an SEO expert</button>
                    </div>
                    <div class="postcard-address">
                        <div class="stamp-row" aria-hidden="true">
                            <svg class="postmark" viewBox="0 0 230 170" fill="none" stroke="#a4a8a9" stroke-width="2.5"><circle cx="80" cy="85" r="72"/><circle cx="80" cy="85" r="49"/><path d="M158 52c14-10 24 10 40 0s22 6 32 0M160 76c14-10 24 10 40 0s22 6 32 0M160 100c14-10 24 10 40 0s22 6 32 0M156 124c14-10 24 10 40 0s22 6 32 0"/><path id="pmTop" d="M22 85a58 58 0 0 1 116 0" stroke="none"/><path id="pmLow" d="M16 88a64 64 0 0 0 128 0" stroke="none"/><g fill="#6d7173" stroke="none" font-weight="700" text-anchor="middle"><text font-size="13.5" letter-spacing="1"><textPath href="#pmTop" startOffset="50%">COIMBATORE</textPath></text><text font-size="13" letter-spacing="1"><textPath href="#pmLow" startOffset="50%">INDIA</textPath></text><text x="80" y="82" font-size="15">SINCE</text><text x="80" y="103" font-size="20">2010</text></g></svg>
                            <span class="stamp"><span><img src="<?= asset('images/home/xcodefix-mascot-400.webp') ?>" width="400" height="446" alt="" loading="lazy" decoding="async"></span></span>
                        </div>
                        <!-- Spam checks used by the current mail script. People do not see these. -->
                        <div class="hide-robot" aria-hidden="true"><label for="firstname">Leave this empty</label><input type="text" id="firstname" name="firstname" tabindex="-1" autocomplete="off"></div>
                        <input type="hidden" name="form_time" value="<?= time() ?>">
                        <div class="field"><?= icon('user') ?><label for="wenmers">Name</label><input type="text" id="wenmers" name="wenmers" autocomplete="name" minlength="2" maxlength="100" required></div>
                        <div class="field"><?= icon('phone') ?><label for="phne">Phone</label><input type="tel" id="phne" name="phne" autocomplete="tel" minlength="10" maxlength="15" required></div>
                        <div class="field"><?= icon('envelope-simple') ?><label for="eail">Email</label><input type="email" id="eail" name="eail" autocomplete="email" required></div>
                        <div class="field"><?= icon('globe-simple') ?><label for="svweb">Website</label><input type="text" id="svweb" name="svweb" inputmode="url" autocomplete="url" placeholder="example.com" required></div>
                        <div class="field"><?= icon('magnifying-glass') ?><label for="svicers">Service</label>
                            <select id="svicers" name="svicers" required>
                                <option>Organic SEO</option>
                                <option>Content Writing</option>
                                <option>Website with SEO</option>
                                <option>Link Building</option>
                                <option>Free SEO Audit</option>
                            </select>
                        </div>
                    </div>
                </form>
                <img class="paper-plane" src="<?= asset('images/home/paper-plane.webp') ?>" width="230" height="230" alt="" loading="lazy" decoding="async">
            </div>
            <ul class="contact-links">
                <li><a href="tel:+918925849984"><?= icon('phone-fill') ?>+91 89258 49984</a></li>
                <li><a href="https://wa.me/918925849984" target="_blank" rel="noopener"><?= icon('whatsapp-logo') ?>WhatsApp us</a></li>
                <li><a href="mailto:sales@xcodefix.com"><?= icon('envelope-simple-fill') ?>sales@xcodefix.com</a></li>
            </ul>
        </div>
    </section>

</main>

<!-- Client video player. The YouTube video loads only after a visitor presses play. -->
<dialog class="video-dialog" id="videoDialog" aria-label="Client video">
    <button class="dialog-close" type="button"><span class="visually-hidden">Close video</span><?= icon('x') ?></button>
    <div class="video-box"></div>
</dialog>

<?php include __DIR__ . '/includes/footer.php'; ?>
