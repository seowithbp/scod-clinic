<?php
/**
 * Title, description, canonical, robots, Open Graph and structured data for every page.
 *
 * Prints once per request. Pages with their own <head> include it there;
 * includes/header.php includes it for the blog posts. To change a title or a
 * description, edit $seoPages. Blog posts not listed keep the $meta_title and
 * $meta_description set at the top of their own file.
 */
if (defined('SCOD_SEO')) {
    return;
}
define('SCOD_SEO', true);

$seoBase = 'https://scodclinic.com';
$seoFile = $_SERVER['SCRIPT_FILENAME'];
$seoPath = preg_replace('~(^|/)index$~', '$1', preg_replace('~\.php$~', '', ltrim($_SERVER['SCRIPT_NAME'], '/')));

// path => [title (60 characters max), description (155 max), breadcrumb name]
$seoPages = [
    '' => ['SCOD Clinic | Surgical Center for Obesity and Diabetes', 'SCOD Clinic in Delhi offers bariatric, metabolic and laparoscopic surgery and medical weight management, led by Dr. Arush Sabharwal.', 'Home'],
    'about' => ['Dr. Arush Sabharwal | Bariatric Surgeon, SCOD Clinic', 'Meet Dr. Arush Sabharwal (MBBS, MS, FMAS, DMAS), founder and chairman of SCOD Clinic, Delhi, and a bariatric and metabolic surgeon.', 'Dr. Arush Sabharwal'],
    'about-clinic' => ['About SCOD Clinic, Delhi | Obesity & Diabetes Care', 'Learn about SCOD Clinic, Delhi: the family medical legacy behind it, the team and its approach to obesity, diabetes and metabolic care.', 'About SCOD Clinic'],
    'contact' => ['Contact SCOD Clinic | Vasant Vihar & Karol Bagh, Delhi', 'Contact SCOD Clinic in Vasant Vihar or Karol Bagh, New Delhi. Call +91 81301 30489, Monday to Saturday, 9 AM to 6 PM.', 'Contact'],
    'dr-shivani-sabharwal' => ['Dr. Shivani Sabharwal | Gynaecologist, SCOD Clinic', 'Dr. Shivani Sabharwal is a consultant gynaecologist and laparoscopic surgeon at SCOD Clinic, Delhi, with a focus on minimally invasive procedures.', 'Dr. Shivani Sabharwal'],
    'feel-great-system' => ['Feel Great System | Metabolic Wellness at SCOD Clinic', 'Read about the Feel Great System at SCOD Clinic, Delhi: what it is, how it works and how it fits into metabolic health and weight care.', 'Feel Great System'],
    'international-bariatric' => ['International Bariatric Centers | SCOD Clinic', 'SCOD Clinic’s international work in bariatric and metabolic surgery, and how patients outside India can reach our surgical team.', 'International Bariatric Surgery'],
    'international-patients' => ['International Patient Services | SCOD Clinic, India', 'Bariatric and metabolic surgery in Delhi for international patients, with help for travel, stay and follow-up at SCOD Clinic.', 'International Patients'],
    'patient-journey' => ['Your Bariatric Surgery Journey, Step by Step | SCOD', 'What happens before, during and after bariatric surgery at SCOD Clinic, from the first consultation to long-term follow-up.', 'Patient Journey'],
    'privacy-policy' => ['Privacy Policy | SCOD Clinic', 'How SCOD Clinic collects, uses and protects your personal and health data under India’s Digital Personal Data Protection Act, 2023.', 'Privacy Policy'],
    'resources' => ['Patient Resources & FAQs | Preparing for Surgery - SCOD', 'Checklists, FAQs and guides from SCOD Clinic to help you prepare for bariatric surgery and recover after it.', 'Patient Resources'],
    'risks-costs' => ['Bariatric Surgery Risks, Costs & Insurance | SCOD Clinic', 'Understand the risks of bariatric surgery, what affects its cost and how insurance works, from the team at SCOD Clinic, Delhi.', 'Risks, Costs & Insurance'],
    'surgery-overview' => ['Surgery Overview | Bariatric & Laparoscopic - SCOD', 'An overview of the surgeries at SCOD Clinic, Delhi, from bariatric and metabolic surgery to laparoscopic procedures.', 'Surgery Overview'],
    'testimonials' => ['Patient Stories & Videos | SCOD Clinic', 'Patients of SCOD Clinic talk about their weight loss surgery and recovery, in their own words and on video.', 'Patient Stories'],
    'thank-you' => ['Thank You | SCOD Clinic', 'Thank you for contacting SCOD Clinic. Our team will get back to you shortly.', 'Thank You'],
    'services/' => ['Surgical Services in Delhi | SCOD Clinic', 'All services at SCOD Clinic, Delhi: bariatric, metabolic and laparoscopic surgery, body contouring, diet counselling and medical weight loss.', 'Services'],
    'services/bariatric-surgery' => ['Bariatric Surgeon in Delhi | Dr. Arush Sabharwal', 'Looking for a bariatric surgeon in Delhi? Dr. Arush Sabharwal explains weight loss surgery options, who they suit, recovery and follow-up.', 'Bariatric Surgery'],
    'services/body-contouring' => ['Body Contouring Treatment in Delhi | Dr. Arush Sabharwal', 'Body contouring in Delhi with Dr. Arush Sabharwal, including options for loose skin after major weight loss. Book a consultation.', 'Body Contouring'],
    'services/hernia-surgery' => ['Hernia Surgery in Delhi | Dr. Arush Sabharwal, SCOD', 'Hernia surgery in Delhi at SCOD Clinic: types of hernia, keyhole and open repair, mesh, recovery time, and the warning signs that need emergency care.', 'Hernia Surgery'],
    'services/laparoscopic-surgery' => ['Laparoscopic Surgeon in Delhi NCR | Dr. Arush Sabharwal', 'Laparoscopic (keyhole) surgery in Delhi NCR with Dr. Arush Sabharwal. Read about the procedures, preparation and recovery.', 'Laparoscopic Surgery'],
    'services/metabolic-surgery' => ['Metabolic Surgery in Delhi | Dr. Arush Sabharwal', 'Medical and surgical metabolic care in Delhi with Dr. Arush Sabharwal for people living with obesity, diabetes and related conditions.', 'Metabolic Management'],
    'services/obesity-management' => ['Dietician & Nutrition Counselling in Delhi | SCOD Clinic', 'Diet and nutrition counselling in Delhi at SCOD Clinic, with meal plans and support for weight management before and after surgery.', 'Diet & Nutrition'],
    'services/weight-loss-injectables' => ['Weight Loss Injections in Delhi | Dr. Arush Sabharwal', 'Doctor-supervised weight loss injections in Delhi at SCOD Clinic. Learn how they work, who may be suitable and the possible side effects.', 'Weight Loss Injectables'],
    'services/weight-regain' => ['Managing Weight Regain After Surgery | SCOD Clinic', 'Regaining weight after bariatric surgery? SCOD Clinic, Delhi offers assessment, nutrition plans and long-term support.', 'Weight Regain'],
    'blog/' => ['Health Insights & Blogs - SCOD Clinic', 'Articles on bariatric surgery, weight management, hernia, gallbladder and laparoscopic surgery from the team at SCOD Clinic, Delhi.', 'Blog'],
    'blog/page-2' => ['Health Insights & Blogs, Page 2 - SCOD Clinic', 'More articles on bariatric surgery, weight loss and laparoscopic surgery from the team at SCOD Clinic, Delhi. Page 2.', 'Blog, Page 2'],
    'blog/page-3' => ['Health Insights & Blogs, Page 3 - SCOD Clinic', 'More articles on bariatric surgery, weight loss and laparoscopic surgery from the team at SCOD Clinic, Delhi. Page 3.', 'Blog, Page 3'],
];

// Blog posts whose own title or description was missing or too long. null keeps the post's own.
$seoPosts = [
    'are-weight-loss-injections-safe' => [null, 'Are weight loss injections safe? How they work, common side effects and why medical supervision matters.'],
    'bariatric-surgery-in-hindi' => ['बेरिएट्रिक सर्जरी: लक्षण और रिकवरी | SCOD Clinic', 'बेरिएट्रिक सर्जरी क्या है, किसे ज़रूरत हो सकती है, इसके प्रकार, जोखिम और रिकवरी के बारे में आसान हिंदी में जानें।'],
    'can-a-person-drink-alcohol-after-bariatric-surgery' => ['Can You Drink Alcohol After Bariatric Surgery? {2026}', null],
    'can-b12-injections-cause-weight-loss' => [null, 'Can B12 injections cause weight loss? What vitamin B12 does in the body, who may need it and what it can and cannot do for weight.'],
    'can-bariatric-surgery-cause-death' => ['Can Bariatric Surgery Cause Death? Risks Explained', 'Can bariatric surgery cause death? Read about the risk, the most common causes and the steps that make weight loss surgery safer.'],
    'can-bariatric-surgery-cause-heart-problems' => [null, 'Can bariatric surgery cause heart problems? Read about possible heart risks, warning signs and how patients are checked before surgery.'],
    'can-bariatric-surgery-cause-kidney-failure' => [null, 'Can bariatric surgery cause kidney failure? Learn how surgery can affect the kidneys, who is at higher risk and how to lower that risk.'],
    'can-bariatric-surgery-reverse-diabetes' => [null, 'Can bariatric surgery reverse diabetes? What remission means, how surgery affects blood sugar and who may be a candidate.'],
    'can-hernia-be-cured-without-surgery' => [null, 'Can a hernia be treated without surgery? Learn when watchful waiting is an option, what trusses do and when surgery is needed.'],
    'can-i-smoke-after-gallbladder-surgery' => [null, 'Can you smoke after gallbladder surgery? How smoking affects healing, the risks involved and what doctors advise during recovery.'],
    'can-umbilical-hernia-be-treated-without-surgery' => ['Umbilical Hernia Treatment Without Surgery in Adults', 'Can an adult umbilical hernia be treated without surgery? When it can be watched, what belts and exercise can do, and when repair is needed.'],
    'can-you-have-bariatric-surgery-after-a-heart-attack' => [null, 'Can you have bariatric surgery after a heart attack? How doctors assess heart health, when to wait and which checks are needed first.'],
    'can-you-smoke-after-bariatric-surgery' => [null, 'Can you smoke after bariatric surgery? Learn how smoking raises the risk of ulcers, leaks and slow healing, and how to quit.'],
    'does-bariatric-surgery-affect-pregnancy' => [null, 'Does bariatric surgery affect pregnancy? Read about timing, nutrition, monitoring and what to discuss with your doctors first.'],
    'does-bariatric-surgery-lower-blood-pressure' => [null, 'Does bariatric surgery lower blood pressure? How weight loss surgery can affect hypertension, medicines and heart health.'],
    'does-body-contouring-really-work' => [null, 'Does body contouring really work? Learn about the types of treatment, who is suitable, the limits and how long results can last.'],
    'does-insurance-cover-gallbladder-surgery' => [null, 'Most Indian health policies cover gallbladder surgery, often after a 24-month waiting period for gallstones. See the rules, emergencies, limits and papers.'],
    'how-a-keyhole-surgery-is-performed' => [null, 'How is keyhole surgery performed? A step-by-step look at preparation, small cuts, the camera, the procedure and recovery.'],
    'how-can-i-get-gastric-bypass-surgery' => [null, 'How can you get gastric bypass surgery? Read about eligibility, tests, the consultation, insurance and how to prepare.'],
    'how-do-you-lose-weight-after-bariatric-surgery' => ['How Do You Lose Weight After Bariatric Surgery? | SCOD', 'How does weight loss happen after bariatric surgery? Learn about portion size, hormones, diet stages, exercise and follow-up.'],
    'how-does-gastric-bypass-work' => [null, 'How does gastric bypass work? Learn how the surgery changes the stomach and intestine, how it affects hunger and what to expect.'],
    'how-does-our-digestive-system-work-after-weight-loss-surgery' => ['Digestion After Weight Loss Surgery: What Changes | SCOD', 'How does digestion change after weight loss surgery? Learn what happens to the stomach, absorption, vitamins and bowel habits.'],
    'how-does-weight-loss-surgery-work' => [null, 'How does weight loss surgery work? A simple guide to restriction, absorption, hunger hormones and the main types of procedure.'],
    'how-is-gastric-bypass-surgery-more-effective-than-other-procedures' => ['Gastric Bypass vs Other Weight Loss Procedures | SCOD', 'How does gastric bypass compare with other weight loss procedures? Read about how it works, benefits, risks and who it may suit.'],
    'how-long-does-appendix-surgery-take' => [null, 'Appendix surgery usually takes about 30 to 60 minutes, and longer if the appendix has burst. See total hospital time, days in hospital and recovery.'],
    'how-long-does-body-contouring-last' => [null, 'How long does body contouring last? Learn what affects results, how weight changes matter and how to care for your body afterwards.'],
    'how-long-does-it-take-to-recover-from-bariatric-surgery' => [null, 'How long does it take to recover from bariatric surgery? A week-by-week guide to rest, diet, work, exercise and follow-up visits.'],
    'how-long-does-laparoscopic-appendectomy-surgery-take' => ['How Long Does an Appendectomy Take? Surgery Time by Case', 'Laparoscopic appendix surgery usually takes 30 to 60 minutes, or 60 to 90 if the appendix has burst. See total hospital time, stay and recovery.'],
    'how-long-is-robotic-gallbladder-surgery' => [null, 'How long is robotic gallbladder surgery? Learn about the time in theatre, what affects it, how it is done and the recovery period.'],
    'how-much-weight-loss-after-bariatric-surgery' => [null, 'How much weight can you lose after bariatric surgery? Learn how it varies by procedure, month by month, and what affects it.'],
    'how-to-gain-weight-after-gallbladder-surgery' => [null, 'Losing weight after gallbladder surgery? Learn how to gain it back safely with the right foods, meal timing and medical advice.'],
    'how-to-get-rid-of-co2-after-laparoscopic-surgery' => ['How to Get Rid of CO2 After Laparoscopic Surgery | SCOD', 'Gas pain after laparoscopic surgery? Learn why CO2 is used, how long it can last and simple ways to ease shoulder and belly pain.'],
    'how-to-sleep-after-gallbladder-surgery' => [null, 'Sleep on your back with your upper body raised for the first nights. Turn to your side when it no longer hurts. See tips, recovery time and warning signs.'],
    'is-laparoscopic-surgery-a-major-surgery' => [null, 'Is laparoscopic surgery a major surgery? Learn how it is classified, how it differs from open surgery, the risks and recovery.'],
    'is-ozempic-used-for-weight-loss' => ['Is Ozempic Used for Weight Loss? Key Facts | SCOD Clinic', null],
    'is-sagging-skin-after-bariatric-surgery-normal' => [null, 'Is sagging skin normal after bariatric surgery? Learn why it happens, what affects it and the surgical and non-surgical options.'],
    'top-10-bariatric-surgeons-in-delhi' => ['Bariatric Surgeons in Delhi: How to Choose | SCOD Clinic', 'How to choose a bariatric surgeon in Delhi: qualifications, experience, hospital facilities, follow-up care and questions to ask.'],
    'what-happens-if-a-hernia-is-left-untreated' => [null, 'What happens if a hernia is left untreated? Learn about growth, pain, obstruction, strangulation and the signs of an emergency.'],
    'what-is-done-in-bariatric-surgery' => [null, 'What is done in bariatric surgery? A simple guide to the types, the steps on the day, hospital stay, risks and life afterwards.'],
    'what-is-the-minimum-weight-for-bariatric-surgery' => [null, 'What is the minimum weight for bariatric surgery? Learn how BMI and health conditions decide who may be eligible.'],
    'what-is-the-normal-size-of-appendix' => ['Normal Appendix Size in mm: Width, Length & 7 mm Meaning', 'Normal appendix size in adults is up to about 6 mm wide and 6 to 9 cm long. See what 6, 7, 8 or 10 mm on a scan can mean and when to see a doctor.'],
    'what-not-to-eat-after-hernia-surgery' => [null, 'After hernia surgery, avoid foods that cause constipation or gas. See what to eat and avoid, whether coffee is fine, and tips for constipation.'],
    'what-to-eat-after-appendix-surgery' => ['What to Eat After Appendix Surgery: Day-by-Day Food List', 'What to eat after appendix surgery, day by day: clear liquids, soft foods, protein and fibre, plus the foods to avoid while you heal.'],
    'what-to-eat-after-laparoscopic-surgery' => [null, 'Start with sips of water, then light foods such as khichdi, curd and soup. See when you can eat solid food, and whether coffee or noodles are fine.'],
    'when-can-i-start-exercising-after-bariatric-surgery' => [null, 'When can you exercise after bariatric surgery? A week-by-week guide to walking, strength training and when to slow down.'],
    'when-is-bariatric-surgery-recommended' => [null, 'When is bariatric surgery recommended? Learn about BMI, health conditions, earlier weight loss attempts and the checks needed.'],
    'which-size-of-gallbladder-stone-is-dangerous' => ['Gallbladder Stone Size in mm: Which Size Is Dangerous?', 'Is a 5 mm, 10 mm or 20 mm gallbladder stone dangerous? See the size chart, why symptoms matter more than size, and the signs that need urgent care.'],
    'why-is-my-stomach-bigger-after-hernia-surgery' => ['Stomach Bigger After Hernia Surgery? Will It Go Down?', 'A bigger stomach after hernia surgery is usually swelling, gas or fluid. See how many weeks it takes to go down and the signs to call your surgeon.'],
    'why-obesity-is-health-problem' => [null, 'Why is obesity a health problem? Learn how it affects the heart, blood sugar, joints, sleep and mood, and how it can be managed.'],
];

$seoIsPost = false;
if (isset($seoPages[$seoPath])) {
    [$seoTitle, $seoDesc, $seoName] = $seoPages[$seoPath];
} elseif (isset($location) && preg_match('~^(bariatric-surgeon|gallbladder-surgeon|weight-loss-surgery)-in-~', $seoPath, $seoMatch)) {
    [$seoTitle, $seoDesc] = [
        'bariatric-surgeon' => ['Bariatric Surgeon in %s', 'Looking for a bariatric surgeon near %s? Dr. Arush Sabharwal sees patients at SCOD Clinic, Delhi for weight loss surgery and follow-up.'],
        'gallbladder-surgeon' => ['Gallbladder Surgeon in %s', 'Looking for a gallbladder surgeon near %s? Dr. Arush Sabharwal treats gallstones with laparoscopic surgery at SCOD Clinic, Delhi.'],
        'weight-loss-surgery' => ['Weight Loss Surgery in %s', 'Weight loss surgery for patients from %s, Delhi. Dr. Arush Sabharwal explains the options, safety, recovery and follow-up.'],
    ][$seoMatch[1]];
    $seoName = sprintf($seoTitle, $location);
    $seoTitle = $seoName . ' | Dr. Arush Sabharwal';
    $seoDesc = sprintf($seoDesc, $location);
} else {
    $seoIsPost = strpos($seoPath, 'blog/') === 0;
    [$seoOwnTitle, $seoOwnDesc] = $seoPosts[substr($seoPath, 5)] ?? [null, null];
    $seoTitle = $seoOwnTitle ?? $meta_title ?? $page_title ?? 'SCOD Clinic';
    $seoDesc = $seoOwnDesc ?? $meta_description ?? '';
    $seoName = trim(preg_replace('~\s*(\{.*\}|\| SCOD.*|- SCOD.*)\s*$~u', '', $page_title ?? $meta_title ?? $seoTitle));
}

$seoUrl = $seoBase . '/' . $seoPath;
$seoImage = $og_image ?? $seoBase . '/assets/scod/scod-bannner-2.webp';
$seoSource = $seoIsPost ? (string) file_get_contents($seoFile) : '';
if ($seoIsPost && empty($og_image) && preg_match('~<img src="(/blog/media/[^"]+)"~', $seoSource, $seoMatch)) {
    $seoImage = $seoBase . str_replace('%2F', '/', rawurlencode($seoMatch[1]));
}
$seoRobots = $seoPath === 'thank-you' ? 'noindex, follow' : ($meta_robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');

$seoAddress = fn($street, $pin) => ['@type' => 'PostalAddress', 'streetAddress' => $street, 'addressLocality' => 'New Delhi', 'addressRegion' => 'Delhi', 'postalCode' => $pin, 'addressCountry' => 'IN'];
$seoGraph = [[
    '@type' => 'MedicalClinic',
    '@id' => $seoBase . '/#clinic',
    'name' => 'SCOD Clinic',
    'alternateName' => 'Surgical Center for Obesity and Diabetes',
    'url' => $seoBase . '/',
    'logo' => $seoBase . '/assets/scod/Scod-Logo-Big-Size-180x74.webp',
    'image' => $seoBase . '/assets/scod/scod-bannner-2.webp',
    'telephone' => '+91-8130130489',
    'email' => 'info@scodclinic.com',
    'address' => [
        $seoAddress('87, Paschimi Marg, Block D, Vasant Vihar', '110057'),
        $seoAddress('Pal Mohan Bhavan, 3, New Rohtak Rd, Block 66A, Karol Bagh', '110005'),
    ],
    'openingHoursSpecification' => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => '09:00', 'closes' => '18:00'],
    'founder' => ['@type' => 'Person', '@id' => $seoBase . '/#dr-arush-sabharwal', 'name' => 'Dr. Arush Sabharwal', 'jobTitle' => 'Founder & Chairman', 'url' => $seoBase . '/about'],
    'sameAs' => ['https://www.facebook.com/scodllp/', 'https://www.instagram.com/scodclinic/', 'https://in.linkedin.com/company/scodclinic'],
]];
if ($seoPath !== '') {
    $seoCrumbs = [['Home', '/']];
    foreach (['services/' => 'Services', 'blog/' => 'Blog'] as $seoDir => $seoLabel) {
        if (strpos($seoPath, $seoDir) === 0 && $seoPath !== $seoDir) {
            $seoCrumbs[] = [$seoLabel, '/' . $seoDir];
        }
    }
    $seoCrumbs[] = [$seoName, '/' . $seoPath];
    $seoItems = [];
    foreach ($seoCrumbs as $i => [$seoLabel, $seoHref]) {
        $seoItems[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $seoLabel, 'item' => $seoBase . $seoHref];
    }
    $seoGraph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $seoItems];
}
// Posts that carry no BlogPosting schema of their own get one from what the page shows.
if ($seoIsPost && strpos($seoSource, 'BlogPosting') === false) {
    $seoPost = ['@type' => 'BlogPosting', 'mainEntityOfPage' => $seoUrl, 'headline' => $seoName, 'description' => $seoDesc, 'image' => $seoImage, 'author' => ['@id' => $seoBase . '/#clinic'], 'publisher' => ['@id' => $seoBase . '/#clinic']];
    if (preg_match('~>?\s((?:January|February|March|April|May|June|July|August|September|October|November|December) \d{1,2}, 20\d\d)~', $seoSource, $seoMatch)) {
        $seoPost['datePublished'] = date('Y-m-d', strtotime($seoMatch[1]));
    }
    $seoGraph[] = $seoPost;
}
$seoE = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<title><?= $seoE($seoTitle) ?></title>
    <meta name="description" content="<?= $seoE($seoDesc) ?>">
    <link rel="canonical" href="<?= $seoE($seoUrl) ?>">
    <meta name="robots" content="<?= $seoE($seoRobots) ?>">
    <meta property="og:type" content="<?= $seoIsPost ? 'article' : 'website' ?>">
    <meta property="og:site_name" content="SCOD Clinic">
    <meta property="og:title" content="<?= $seoE($seoTitle) ?>">
    <meta property="og:description" content="<?= $seoE($seoDesc) ?>">
    <meta property="og:url" content="<?= $seoE($seoUrl) ?>">
    <meta property="og:image" content="<?= $seoE($seoImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $seoE($seoTitle) ?>">
    <meta name="twitter:description" content="<?= $seoE($seoDesc) ?>">
    <meta name="twitter:image" content="<?= $seoE($seoImage) ?>">
    <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $seoGraph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
