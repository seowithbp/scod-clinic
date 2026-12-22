<?php
$path_prefix = '../';
$is_home = false;
$meta_title = 'Health Insights & Blogs - SCOD Clinic';
$meta_description = 'Expert guidance on bariatric surgery, weight management, and surgical treatments from our team of specialists at SCOD Clinic.';
$canonical_url = 'https://scodclinic.com/blog/';
include __DIR__ . '/../includes/header.php';
?>

    <!-- Hero Section -->
    <section class="bg-gradient-to-b from-blue-50 to-white py-16 md:py-24 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Health <span class="text-scod">Insights</span></h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Expert guidance on bariatric surgery, weight management, and surgical treatments from our team of specialists.</p>
        </div>
    </section>

    <!-- Filter Bar -->
    <div class="bg-white py-6 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-center gap-3">
            <button class="filter-tab active bg-scod text-white px-6 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-blue-700 shadow-md" data-filter="all">All</button>
            <button class="filter-tab bg-gray-100 text-gray-600 px-6 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-scod hover:text-white" data-filter="bariatric-surgery">Bariatric Surgery</button>
            <button class="filter-tab bg-gray-100 text-gray-600 px-6 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-scod hover:text-white" data-filter="weight-loss">Weight Loss</button>
            <button class="filter-tab bg-gray-100 text-gray-600 px-6 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-scod hover:text-white" data-filter="body-contouring">Body Contouring</button>
            <button class="filter-tab bg-gray-100 text-gray-600 px-6 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-scod hover:text-white" data-filter="diabetes">Diabetes</button>
            <button class="filter-tab bg-gray-100 text-gray-600 px-6 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-scod hover:text-white" data-filter="laparoscopic">Laparoscopic</button>
            <button class="filter-tab bg-gray-100 text-gray-600 px-6 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-scod hover:text-white" data-filter="recovery">Recovery Tips</button>
        </div>
    </div>

    <!-- Blog Grid -->
    <main class="max-w-7xl mx-auto px-4 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Blog Card: Can You get Diabetes after Gastric Bypass? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery diabetes recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Diabetes Care</div>
                    <img src="/blog/media/images/can-you-get-diabetes-after-gastric-bypass.jpg" alt="Can You get Diabetes after Gastric Bypass?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        December 21, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-you-get-diabetes-after-gastric-bypass">Can You get Diabetes after Gastric Bypass?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can you get diabetes after gastric bypass? Learn about diabetes remission vs. relapse, new-onset diabetes risk, reactive hypoglycemia, HbA1c monitoring, and prevention by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-you-get-diabetes-after-gastric-bypass" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How Gallbladder Stones are formed? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Gallbladder Care</div>
                    <img src="/blog/media/images/how-gallbladder-stones-are-formed.jpg" alt="How Gallbladder Stones are formed?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        December 18, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-gallbladder-stones-are-formed">How Gallbladder Stones are formed?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">How gallbladder stones are formed? Learn why stones form in the gallbladder, cholesterol vs. pigment stones, why women are at higher risk, formation speed, and treatment by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-gallbladder-stones-are-formed" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Is Body Contouring Safe? {Complete Guide} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="body-contouring recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Body Contouring</div>
                    <img src="/blog/media/images/is-body-contouring-safe.jpg" alt="Is Body Contouring Safe? {Complete Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        December 15, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/is-body-contouring-safe">Is Body Contouring Safe? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Is body contouring safe? Explore the safety of surgical and non-surgical body contouring, potential risks, ideal candidate criteria, and recovery guidelines by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/is-body-contouring-safe" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can Gastric Bypass patients take Antibiotics? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Care</div>
                    <img src="/blog/media/images/can-gastric-bypass-patients-take-antibiotics.jpg" alt="Can Gastric Bypass patients take Antibiotics?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        December 12, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-gastric-bypass-patients-take-antibiotics">Can Gastric Bypass patients take Antibiotics?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can gastric bypass patients take antibiotics? Learn how antibiotic absorption changes after Roux-en-Y gastric bypass, safe liquid vs. pill forms, crushing rules, and gut protection by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-gastric-bypass-patients-take-antibiotics" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can You have Bariatric Surgery after a Heart attack? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Heart Health</div>
                    <img src="/blog/media/images/can-you-have-bariatric-surgery-after-a-heart-attack.jpg" alt="Can You have Bariatric Surgery after a Heart attack?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        December 09, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-you-have-bariatric-surgery-after-a-heart-attack">Can You have Bariatric Surgery after a Heart attack?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can you have bariatric surgery after a heart attack? Learn about safe waiting timelines, cardiac clearance tests, medication protocols, and cardiovascular benefits by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-you-have-bariatric-surgery-after-a-heart-attack" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How long Does Appendix Surgery take? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic Care</div>
                    <img src="/blog/media/images/how-long-does-appendix-surgery-take.jpg" alt="How long Does Appendix Surgery take?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        December 06, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-long-does-appendix-surgery-take">How long Does Appendix Surgery take?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">How long does appendix surgery take? Learn the exact duration of laparoscopic vs. open appendectomy, operating room timeline, hospital stay, and recovery by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-long-does-appendix-surgery-take" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can I Smoke After Gallbladder Surgery? {Complete Guide} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Gallbladder Recovery</div>
                    <img src="/blog/media/images/can-i-smoke-after-gallbladder-surgery.jpg" alt="Can I Smoke After Gallbladder Surgery? {Complete Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        December 03, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-i-smoke-after-gallbladder-surgery">Can I Smoke After Gallbladder Surgery? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can I smoke after gallbladder surgery? Learn how long to wait before smoking, risks of coughing, delayed wound healing, vaping safety, and recovery tips by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-i-smoke-after-gallbladder-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: What happens if a Hernia is left Untreated? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Hernia Care</div>
                    <img src="/blog/media/images/what-happens-if-a-hernia-is-left-untreated.jpg" alt="What happens if a Hernia is left Untreated?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 30, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/what-happens-if-a-hernia-is-left-untreated">What happens if a Hernia is left Untreated?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">What happens if a hernia is left untreated? Learn about hernia enlargement, incarceration, bowel obstruction, strangulation emergencies, and safe laparoscopic repair by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/what-happens-if-a-hernia-is-left-untreated" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Which Size of Gallbladder Stone Is Dangerous? {Simple Guide} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Gallbladder Care</div>
                    <img src="/blog/media/images/which-size-of-gallbladder-stone-is-dangerous.jpg" alt="Which Size of Gallbladder Stone Is Dangerous? {Simple Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 27, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/which-size-of-gallbladder-stone-is-dangerous">Which Size of Gallbladder Stone Is Dangerous? {Simple Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Which size of gallbladder stone is dangerous? Understand small vs. large gallstones in mm, common bile duct blockage, acute pancreatitis, and treatment options by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/which-size-of-gallbladder-stone-is-dangerous" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How Long Does It Take to Recover from Bariatric Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Recovery Timeline</div>
                    <img src="/blog/media/images/how-long-does-it-take-to-recover-from-bariatric-surgery.jpg" alt="How Long Does It Take to Recover from Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 24, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-long-does-it-take-to-recover-from-bariatric-surgery">How Long Does It Take to Recover from Bariatric Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">How long does it take to recover from bariatric surgery? Explore the week-by-week recovery timeline, hospital stay, diet stages, work return, and healing tips by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-long-does-it-take-to-recover-from-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: When Can I start exercising after Bariatric Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Exercise &amp; Recovery</div>
                    <img src="/blog/media/images/when-can-i-start-exercising-after-bariatric-surgery.jpg" alt="When Can I start exercising after Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 21, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/when-can-i-start-exercising-after-bariatric-surgery">When Can I start exercising after Bariatric Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Wondering when can I start exercising after bariatric surgery? Discover safe walking guidelines, gym workout timelines, lifting restrictions, and recovery advice by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/when-can-i-start-exercising-after-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Is Sagging Skin After Bariatric Surgery Normal? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Body &amp; Recovery</div>
                    <img src="/blog/media/images/is-sagging-skin-after-bariatric-surgery-normal.jpg" alt="Is Sagging Skin After Bariatric Surgery Normal?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 18, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/is-sagging-skin-after-bariatric-surgery-normal">Is Sagging Skin After Bariatric Surgery Normal?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Wondering if sagging skin after bariatric surgery is normal? Understand why loose skin occurs, how skin elasticity works, non-surgical management, and body contouring by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/is-sagging-skin-after-bariatric-surgery-normal" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can You Smoke After Bariatric Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Safety</div>
                    <img src="/blog/media/images/can-you-smoke-after-bariatric-surgery.jpg" alt="Can You Smoke After Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 12, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-you-smoke-after-bariatric-surgery">Can You Smoke After Bariatric Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can you smoke after bariatric surgery? Learn why smoking is strictly prohibited, risks of marginal ulcers, staple leaks, vaping safety, and cessation tips by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-you-smoke-after-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Why Obesity is Health Problem? {Full Guide} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss diabetes">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Obesity &amp; Health</div>
                    <img src="/blog/media/images/why-obesity-is-health-problem.jpg" alt="Why Obesity is Health Problem? {Full Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 09, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/why-obesity-is-health-problem">Why Obesity is Health Problem? {Full Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Why is obesity a health problem? Understand how excess visceral fat affects the heart, liver, joints, metabolism, and lifespan, plus solutions by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/why-obesity-is-health-problem" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How can I get Gastric Bypass Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/how-can-i-get-gastric-bypass-surgery.jpg" alt="How can I get Gastric Bypass Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 06, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-can-i-get-gastric-bypass-surgery">How can I get Gastric Bypass Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Learn step-by-step how to get gastric bypass surgery: qualification criteria, BMI requirements, preoperative medical workup, insurance approval, procedure steps, and recovery guidance.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-can-i-get-gastric-bypass-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: What is Done in Bariatric Surgery? {In 2026} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/what-is-done-in-bariatric-surgery.jpg" alt="What is Done in Bariatric Surgery? {In 2026}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        November 03, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/what-is-done-in-bariatric-surgery">What is Done in Bariatric Surgery? {In 2026}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover what is done in bariatric surgery in 2026: surgical steps, sleeve gastrectomy, gastric bypass, recovery, and FAQs explained by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/what-is-done-in-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Is Laparoscopic Surgery a Major Surgery? {Complete Guide} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic Surgery</div>
                    <img src="/blog/media/images/is-laparoscopic-surgery-a-major-surgery.jpg" alt="Is Laparoscopic Surgery a Major Surgery? {Complete Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 27, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/is-laparoscopic-surgery-a-major-surgery">Is Laparoscopic Surgery a Major Surgery? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Is laparoscopic surgery a major surgery? Learn why minimally invasive keyhole procedures are medically classified as major surgeries, recovery tips, risks, and FAQs by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/is-laparoscopic-surgery-a-major-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How does our Digestive System work after Weight Loss surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/how-does-our-digestive-system-work-after-weight-loss-surgery.jpg" alt="How does our Digestive System work after Weight Loss surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 24, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-does-our-digestive-system-work-after-weight-loss-surgery">How does our Digestive System work after Weight Loss surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover how our digestive system works after weight loss surgery. Learn about anatomical rewiring, nutrient absorption, gut hormones, and recovery tips by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-does-our-digestive-system-work-after-weight-loss-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: What not to Eat after Hernia Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Hernia Care</div>
                    <img src="/blog/media/images/what-not-to-eat-after-hernia-surgery.jpg" alt="What not to Eat after Hernia Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 21, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/what-not-to-eat-after-hernia-surgery">What not to Eat after Hernia Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Wondering what not to eat after hernia surgery? Discover the foods that trigger gas, bloating, and constipation, plus recovery diet tips by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/what-not-to-eat-after-hernia-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How does Weight Loss Surgery work? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery weight-loss">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/how-does-weight-loss-surgery-work.jpg" alt="How does Weight Loss Surgery work?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 18, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-does-weight-loss-surgery-work">How does Weight Loss Surgery work?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover how weight loss surgery works through stomach restriction, hunger hormone suppression (ghrelin & GLP-1), metabolic reset, and diabetes remission by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-does-weight-loss-surgery-work" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can Hernia be Cured without Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/can-hernia-be-cured-without-surgery.jpg" alt="Can Hernia be Cured without Surgery? {Complete Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 15, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-hernia-be-cured-without-surgery">Can Hernia be Cured without Surgery? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can a hernia be cured without surgery? Discover whether hernias heal on their own, non-surgical options, hernia belt facts, risks of waiting, and modern laparoscopic repair by Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-hernia-be-cured-without-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How a Keyhole Surgery is performed? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/how-a-keyhole-surgery-is-performed.jpg" alt="How a Keyhole Surgery is performed?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 12, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-a-keyhole-surgery-is-performed">How a Keyhole Surgery is performed?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Understand how a keyhole surgery is performed step-by-step in simple language, covering laparoscopy equipment, recovery timeline, benefits, FAQs, and expert insights from Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-a-keyhole-surgery-is-performed" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: What to Eat after Appendix Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/what-to-eat-after-appendix-surgery.jpg" alt="What to Eat after Appendix Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 9, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/what-to-eat-after-appendix-surgery">What to Eat after Appendix Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Wondering what to eat after appendix surgery? Discover the best foods to eat, foods to avoid, a 4-phase recovery diet plan, FAQs, and expert advice from Dr. Arush Sabharwal.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/what-to-eat-after-appendix-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How is Gastric Bypass Surgery more effective than Other Procedures? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/how-is-gastric-bypass-surgery-more-effective-than-other-procedures.jpg" alt="How is Gastric Bypass Surgery more effective than Other Procedures?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 6, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-is-gastric-bypass-surgery-more-effective-than-other-procedures">How is Gastric Bypass Surgery more effective than Other Procedures?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover why Roux-en-Y gastric bypass surgery is considered the gold standard in bariatric surgery, comparing its effectiveness, diabetes remission, and weight loss to other procedures.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-is-gastric-bypass-surgery-more-effective-than-other-procedures" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Why is My Stomach Bigger after Hernia Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/why-is-my-stomach-bigger-after-hernia-surgery.jpg" alt="Why is My Stomach Bigger after Hernia Surgery? {2026 Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        October 3, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/why-is-my-stomach-bigger-after-hernia-surgery">Why is My Stomach Bigger after Hernia Surgery? {2026 Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover why your stomach is bigger after hernia surgery, common causes like laparoscopic CO2 gas, edema, and seromas, recovery timelines, and expert advice.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/why-is-my-stomach-bigger-after-hernia-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Does Hernia Come Back After Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/does-hernia-come-back-after-surgery.jpg" alt="Does Hernia Come Back After Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 30, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/does-hernia-come-back-after-surgery">Does Hernia Come Back After Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover why hernias recur after surgery, recurrence rates with modern mesh vs suture repair, key risk factors, warning signs of recurrence, and expert prevention tips.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/does-hernia-come-back-after-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: What is the Normal Size of Appendix? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/what-is-the-normal-size-of-appendix.jpg" alt="What is the Normal Size of Appendix? {Complete Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 27, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/what-is-the-normal-size-of-appendix">What is the Normal Size of Appendix? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover the normal size of the human appendix in mm and cm in adults, imaging criteria on ultrasound and CT scans, and what to do if your appendix is enlarged.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/what-is-the-normal-size-of-appendix" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How Long does Body Contouring last? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="body-contouring">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Body Contouring</div>
                    <img src="/blog/media/images/how-long-does-body-contouring-last.jpg" alt="How Long does Body Contouring last?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 24, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-long-does-body-contouring-last">How Long does Body Contouring last?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover how long body contouring results last, comparing surgical vs non-surgical procedures, fat cell biology, and expert tips to maintain your sculpted contours for life.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-long-does-body-contouring-last" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How to Sleep after Gallbladder Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Recovery Tips</div>
                    <img src="/blog/media/images/how-to-sleep-after-gallbladder-surgery.jpg" alt="How to Sleep after Gallbladder Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 21, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-to-sleep-after-gallbladder-surgery">How to Sleep after Gallbladder Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Learn how to sleep after gallbladder surgery safely. Discover best sleeping positions, when to sleep on side/right side, recovery tips, and expert surgical advice.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-to-sleep-after-gallbladder-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Does Insurance Cover Gallbladder Surgery? {2026 Guide} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/does-insurance-cover-gallbladder-surgery.jpg" alt="Does Insurance Cover Gallbladder Surgery? {2026 Guide}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 18, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/does-insurance-cover-gallbladder-surgery">Does Insurance Cover Gallbladder Surgery? {2026 Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Does insurance cover gallbladder surgery? Discover complete 2026 coverage details in India, waiting periods, approved insurers, documents required, and claim approval tips.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/does-insurance-cover-gallbladder-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can you get a Hernia after Keyhole Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/can-you-get-a-hernia-after-keyhole-surgery.jpg" alt="Can you get a Hernia after Keyhole Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 15, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-you-get-a-hernia-after-keyhole-surgery">Can you get a Hernia after Keyhole Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can you get a hernia after keyhole surgery? Learn about port-site hernias, symptoms, recovery time, prevention tips, and expert laparoscopic surgical care.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-you-get-a-hernia-after-keyhole-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How to Gain Weight After Gallbladder Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="recovery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Recovery Tips</div>
                    <img src="/blog/media/images/how-to-gain-weight-after-gallbladder-surgery.jpg" alt="How to Gain Weight After Gallbladder Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 12, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-to-gain-weight-after-gallbladder-surgery">How to Gain Weight After Gallbladder Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Struggling with post-cholecystectomy weight loss? Learn how to gain weight after gallbladder surgery safely with nutrient-dense foods, diet tips, and expert advice.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-to-gain-weight-after-gallbladder-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Is Laparoscopic Surgery Covered by Insurance? {In 2026} -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/is-laparoscopic-surgery-covered-by-insurance.jpg" alt="Is Laparoscopic Surgery Covered by Insurance? {In 2026}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 9, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/is-laparoscopic-surgery-covered-by-insurance">Is Laparoscopic Surgery Covered by Insurance? {In 2026}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover if laparoscopic surgery is covered by health insurance in 2026, eligible surgeries, claim procedures, covered costs, and key FAQs.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/is-laparoscopic-surgery-covered-by-insurance" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Does Bariatric Surgery Affect Pregnancy? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/does-bariatric-surgery-affect-pregnancy.jpg" alt="Does Bariatric Surgery Affect Pregnancy?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        September 6, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/does-bariatric-surgery-affect-pregnancy">Does Bariatric Surgery Affect Pregnancy?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover how bariatric surgery affects pregnancy, fertility benefits, safe conception timelines, nutritional guidelines, and essential key facts.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/does-bariatric-surgery-affect-pregnancy" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: बेरिएट्रिक सर्जरी: लक्षण और रिकवरी (Bariatric Surgery in Hindi) -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/bariatric-surgery-in-hindi.png" alt="बेरिएट्रिक सर्जरी: लक्षण और रिकवरी (Bariatric Surgery in Hindi)" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        August 30, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/bariatric-surgery-in-hindi">बेरिएट्रिक सर्जरी: लक्षण और रिकवरी (Bariatric Surgery in Hindi)</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">बेरिएट्रिक सर्जरी क्या है, इसके लक्षण, अर्थ, रिकवरी प्रक्रिया और side effects की पूरी जानकारी हिंदी में जानें।</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/bariatric-surgery-in-hindi" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>
            <!-- Blog Card: What to Eat after Laparoscopic Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/what-to-eat-after-laparoscopic-surgery.jpg" alt="What to Eat after Laparoscopic Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        August 25, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/what-to-eat-after-laparoscopic-surgery">What to Eat after Laparoscopic Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover what to eat after laparoscopic surgery with our complete phase-by-phase post-operative diet guide, food lists, recovery tips, and clinical advice.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/what-to-eat-after-laparoscopic-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can Umbilical Hernia Be Treated Without Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/can-umbilical-hernia-be-treated-without-surgery.jpg" alt="Can Umbilical Hernia Be Treated Without Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        August 20, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-umbilical-hernia-be-treated-without-surgery">Can Umbilical Hernia Be Treated Without Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can an umbilical hernia be treated or cured without surgery? Discover non-surgical facts, home remedy myths, complications, and modern laparoscopic solutions.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-umbilical-hernia-be-treated-without-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can B12 Injections Cause Weight Loss? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="weight-loss">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Weight Loss</div>
                    <img src="/blog/media/images/can-b12-injections-cause-weight-loss.jpg" alt="Can B12 Injections Cause Weight Loss?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        August 14, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-b12-injections-cause-weight-loss">Can B12 Injections Cause Weight Loss?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can B12 injections cause weight loss? Learn the science, how B12 affects metabolism, deficiency symptoms, oral vs injectable B12, and expert weight management insights.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-b12-injections-cause-weight-loss" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Does Body Contouring Really Work? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="body-contouring">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Body Contouring</div>
                    <img src="/blog/media/images/does-body-contouring-really-work.jpg" alt="Does Body Contouring Really Work?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        August 8, 2025
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/does-body-contouring-really-work">Does Body Contouring Really Work? {2026 Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Does body contouring really work? Discover how body contouring works, surgical vs non-surgical options, cost, recovery, and results in our complete 2026 guide.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/does-body-contouring-really-work" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>
            <!-- Blog Card: Can Bariatric Surgery Cause Heart Problems? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/can-bariatric-surgery-cause-heart-problems.jpg" alt="Can Bariatric Surgery Cause Heart Problems?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        August 3, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-bariatric-surgery-cause-heart-problems">Can Bariatric Surgery Cause Heart Problems? {2026 Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Does bariatric surgery cause heart problems? Learn the facts about weight loss surgery and heart health, cardiovascular benefits, temporary symptoms like heart palpitations, and prevention tips.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-bariatric-surgery-cause-heart-problems" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How Much Weight Loss After Bariatric Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/how-much-weight-loss-after-bariatric-surgery.jpg" alt="How Much Weight Loss After Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        July 27, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-much-weight-loss-after-bariatric-surgery">How Much Weight Loss After Bariatric Surgery? {Expected Results}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Wondering how much weight loss after bariatric surgery to expect? Discover average weight loss timelines, excess weight loss percentages, procedure comparisons, and expert recovery tips.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-much-weight-loss-after-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Is Laparoscopic Surgery Safe? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/is-laparoscopic-surgery-safe.png" alt="Is Laparoscopic Surgery Safe?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        July 21, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/is-laparoscopic-surgery-safe">Is Laparoscopic Surgery Safe? {Real Facts}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Curious about laparoscopic surgery safety? Get real clinical facts, key benefits, potential risks, and post-operative recovery indicators in this detailed guide.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/is-laparoscopic-surgery-safe" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How To Get Rid of CO2 After Laparoscopic Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="laparoscopic">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Laparoscopic</div>
                    <img src="/blog/media/images/how-to-get-rid-of-co2-after-laparoscopic-surgery.jpg" alt="How To Get Rid of CO2 After Laparoscopic Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        July 16, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-to-get-rid-of-co2-after-laparoscopic-surgery">How To Get Rid of CO2 After Laparoscopic Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Struggling with bloating or shoulder pain after keyhole surgery? Discover effective, clinical methods to expel residual CO2 and speed up your recovery.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-to-get-rid-of-co2-after-laparoscopic-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: How to Stop Hair Loss After Bariatric Surgery? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/how-to-stop-hair-loss-after-bariatric-surgery.jpg" alt="How to Stop Hair Loss After Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        July 10, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-to-stop-hair-loss-after-bariatric-surgery">How to Stop Hair Loss After Bariatric Surgery? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Learn how to stop hair loss after bariatric surgery. Understand the causes of hair thinning, recovery timeline, preventative nutrition tips, and FAQs.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-to-stop-hair-loss-after-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can Bariatric Surgery Cause Death? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/can-bariatric-surgery-cause-death.jpg" alt="Can Bariatric Surgery Cause Death?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        July 05, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-bariatric-surgery-cause-death">Can Bariatric Surgery Cause Death? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can bariatric surgery cause death? Read this complete guide to understand the bariatric surgery death rate, risk factors, common causes of mortality, and safety measures.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-bariatric-surgery-cause-death" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Is Bariatric Surgery Covered by Insurance? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/is-bariatric-surgery-covered-by-insurance.jpg" alt="Is Bariatric Surgery Covered by Insurance?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        June 27, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/is-bariatric-surgery-covered-by-insurance">Is Bariatric Surgery Covered by Insurance?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover the essential conditions, waiting periods, pre-requisites, and steps to get health insurance coverage for bariatric surgery in India.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/is-bariatric-surgery-covered-by-insurance" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card: Can Bariatric Surgery Cause Kidney Failure? -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/can-bariatric-surgery-cause-kidney-failure.jpg" alt="Can Bariatric Surgery Cause Kidney Failure?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        June 17, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-bariatric-surgery-cause-kidney-failure">Can Bariatric Surgery Cause Kidney Failure? {2026 Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Can bariatric surgery cause kidney failure? Learn about the risks, causes, prevention tips, and how proper care can help protect kidney health after surgery.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-bariatric-surgery-cause-kidney-failure" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>
            <!-- Blog Card 1 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/can-a-person-drink-alcohol-after-bariatric-surgery.jpg" alt="Can a Person Drink Alcohol after Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        June 11, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-a-person-drink-alcohol-after-bariatric-surgery">Can a Person Drink Alcohol after Bariatric Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Discover the critical guidelines, timelines, and risks associated with drinking alcohol after weight loss surgery, including metabolic changes and safety precautions.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-a-person-drink-alcohol-after-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 2 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/can-bariatric-surgery-be-done-twice.jpg" alt="Can Bariatric Surgery be Done Twice?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        June 5, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-bariatric-surgery-be-done-twice">Can Bariatric Surgery be Done Twice?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Wondering if bariatric surgery can be done twice? Explore the clinical reasons, eligibility criteria, revision procedure options, risks, and recovery expectations.</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-bariatric-surgery-be-done-twice" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 3 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="diabetes">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Diabetes</div>
                    <img src="/blog/media/images/Does-Bariatric-Surgery-Cure-Type-2-Diabetes.jpg" alt="Does Bariatric Surgery Cure Type 2 Diabetes?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        May 20, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/does-bariatric-surgery-cure-type-2-diabetes">Does Bariatric Surgery Cure Type 2 Diabetes?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Yes, bariatric surgery is recommended for people with a BMI of 27.5 or higher who have uncontrolled type 2 diabetes, or for those with a BMI of 32.5 or above...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/does-bariatric-surgery-cure-type-2-diabetes" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 4 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/Minimum-Weight-for-Bariatric-Surgery.jpg" alt="What is the Minimum Weight for Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        May 12, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/what-is-the-minimum-weight-for-bariatric-surgery">What is the Minimum Weight for Bariatric Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Bariatric surgery is one of the most effective treatments for severe obesity and weight-related health problems. Many people who struggle with excess weight often ask...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/what-is-the-minimum-weight-for-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 5 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="weight-loss">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Weight Loss</div>
                    <img src="/blog/media/images/Are-Weight-Loss-Injections-Safe.jpg" alt="Are Weight Loss Injections Safe?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        April 28, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/are-weight-loss-injections-safe">Are Weight Loss Injections Safe? {Complete Guide}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Weight loss injections have become increasingly popular in recent years, especially among people struggling with obesity or those who have not achieved results with diet...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/are-weight-loss-injections-safe" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 6 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/How-Do-You-Lose-Weight-After-Bariatric-Surgery.jpg" alt="How Do You Lose Weight After Bariatric Surgery?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        April 24, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-do-you-lose-weight-after-bariatric-surgery">How Do You Lose Weight After Bariatric Surgery?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Bariatric surgery is not just about reducing the size of your stomach. It is a powerful medical tool designed to help people who struggle with severe obesity regain control...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-do-you-lose-weight-after-bariatric-surgery" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 7 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="weight-loss">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Weight Loss</div>
                    <img src="/blog/media/images/Is-Ozempic-Used-for-Weight-Loss.jpg" alt="Is Ozempic Used for Weight Loss?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        April 20, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/is-ozempic-used-for-weight-loss">Is Ozempic Used for Weight Loss? {Key Insights}</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Ozempic, a medication originally designed to manage type 2 diabetes, has recently gained attention for its role in weight management. Many people today are searching...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/is-ozempic-used-for-weight-loss" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 8 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/Bariatric-Surgery-Lower-Blood-Pressure.jpg" alt="Does Bariatric Surgery Lower Blood Pressure?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        April 15, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/does-bariatric-surgery-lower-blood-pressure">Does Bariatric Surgery Lower Blood Pressure?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Bariatric surgery has been shown to have significant effects on blood pressure regulation. Many patients experience improvement or complete resolution of hypertension following...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/does-bariatric-surgery-lower-blood-pressure" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 9 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/Gastric-Bypass-Work.jpg" alt="How Does Gastric Bypass Work?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        April 10, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/how-does-gastric-bypass-work">How Does Gastric Bypass Work?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Gastric bypass is one of the most commonly performed bariatric surgeries worldwide. It helps patients lose weight by changing how the stomach and small intestine handle food...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/how-does-gastric-bypass-work" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 10 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/Bariatric-Surgery-Recommended.jpg" alt="When is Bariatric Surgery Recommended?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        April 5, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/when-is-bariatric-surgery-recommended">When is Bariatric Surgery Recommended?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Bariatric surgery is recommended for individuals who have been unable to achieve significant weight loss through diet, exercise, or medication. Learn about the key criteria...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/when-is-bariatric-surgery-recommended" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 11 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="diabetes">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Diabetes</div>
                    <img src="/blog/media/images/Bariatric-Surgery-Reverse-Diabetes.jpg" alt="Can Bariatric Surgery Reverse Diabetes?" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        March 28, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/can-bariatric-surgery-reverse-diabetes">Can Bariatric Surgery Reverse Diabetes?</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">One of the most remarkable benefits of bariatric surgery is its ability to improve or even reverse type 2 diabetes. Many patients see dramatic improvements in blood sugar...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/can-bariatric-surgery-reverse-diabetes" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Blog Card 12 -->
            <article class="blog-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all hover:-translate-y-1" data-category="bariatric-surgery">
                <div class="relative aspect-video overflow-hidden bg-blue-50">
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 uppercase tracking-wider border shadow-sm z-10">Bariatric Surgery</div>
                    <img src="/blog/media/images/Top-10-Bariatric-Surgeons-in-Delhi.jpg" alt="Top 10 Bariatric Surgeons in Delhi" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 font-semibold uppercase tracking-wider mb-4">
                        <i data-feather="calendar" class="w-3 h-3"></i>
                        March 20, 2026
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 hover:text-scod transition-colors">
                        <a href="/blog/top-10-bariatric-surgeons-in-delhi">Top 10 Bariatric Surgeons in Delhi</a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">Finding the right bariatric surgeon is crucial for a successful weight loss journey. Here is our list of the top 10 bariatric surgeons in Delhi known for their expertise...</p>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">By SCOD Clinic</span>
                        <a href="/blog/top-10-bariatric-surgeons-in-delhi" class="flex items-center gap-2 text-scod text-sm font-semibold hover:text-blue-700 transition-colors">
                            Read More
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </article>




        </div>
    </main>

    <!-- Pagination -->
    <div class="max-w-7xl mx-auto px-4 py-8 flex justify-center gap-2">
        <span class="w-10 h-10 flex items-center justify-center rounded-lg text-gray-400 border border-gray-200 cursor-not-allowed opacity-50">
            <i data-feather="chevron-left" class="w-4 h-4"></i>
        </span>
        <span class="w-10 h-10 flex items-center justify-center rounded-lg bg-scod text-white font-semibold">1</span>
        <a href="/blog/page-2" class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-scod hover:text-white hover:border-scod transition-colors font-semibold">2</a>
        <a href="/blog/page-3" class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-scod hover:text-white hover:border-scod transition-colors font-semibold">3</a>
        <a href="/blog/page-2" class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-scod hover:text-white hover:border-scod transition-colors">
            <i data-feather="chevron-right" class="w-4 h-4"></i>
        </a>
    </div>

    <!-- Filter Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterTabs = document.querySelectorAll('.filter-tab');
            const blogCards = document.querySelectorAll('.blog-card');

            filterTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const filterValue = this.getAttribute('data-filter');

                    // Update active state
                    filterTabs.forEach(t => {
                        t.classList.remove('bg-scod', 'text-white', 'shadow-md');
                        t.classList.add('bg-gray-100', 'text-gray-600');
                    });
                    this.classList.remove('bg-gray-100', 'text-gray-600');
                    this.classList.add('bg-scod', 'text-white', 'shadow-md');

                    // Filter cards
                    blogCards.forEach(card => {
                        const cardCategory = card.getAttribute('data-category');
                        if (filterValue === 'all' || cardCategory === filterValue) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>

<?php include __DIR__ . '/../includes/footer.php'; ?>