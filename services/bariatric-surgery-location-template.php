<?php
if (!isset($location) || !isset($slug)) {
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: /services/bariatric-surgery");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bariatric Surgeon in <?php echo htmlspecialchars($location); ?> | Dr. Arush Sabharwal</title>
    <meta name="description"
        content="Seeking an experienced bariatric surgeon in <?php echo htmlspecialchars($location); ?>? Dr. Arush Sabharwal offers advanced weight loss surgery, safe procedures, and personalized bariatric care.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
     <meta name="robots" content="index, follow">   
    <link rel="canonical" href="https://scodclinic.com/bariatric-surgeon-in-<?php echo htmlspecialchars($slug); ?>" />
    <script>tailwind.config = { theme: { extend: { colors: { scod: '#1876AA' }, fontFamily: { sans: ['"Nunito Sans"', 'sans-serif'] } } } }</script>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/custom.css">
    <style>
        html {
            scroll-behavior: smooth;
        }
        .observe-animate {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }
        .observe-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Dr. Arush Sabharwal: Bariatric Surgeon in <?php echo htmlspecialchars($location); ?>, India | Diabetes, Weight Loss, Body Contouring, Dietician in <?php echo htmlspecialchars($location); ?>",
  "image": "",
  "@id": "",
  "url": "",
  "telephone": "8130130489",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "66A/2, New Rohtak Rd, Block 67, Karol Bagh",
    "addressLocality": "New Delhi",
    "postalCode": "110005",
    "addressCountry": "IN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 28.6583642,
    "longitude": 77.1937378
  }  
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "What is Bariatric Surgery",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Bariatric surgery is a medical procedure that helps people lose weight by changing the way the digestive system works. It reduces the size of the stomach or changes how food is absorbed, helping patients eat less and feel full sooner. Many people choose Bariatric Surgery in <?php echo htmlspecialchars($location); ?> to manage severe obesity and improve overall health."
    }
  },{
    "@type": "Question",
    "name": "Who is a good candidate for Bariatric Surgery?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Bariatric surgery is usually recommended for people with a Body Mass Index (BMI) above 40, or above 35 with obesity-related health conditions such as diabetes, high blood pressure, or sleep apnea."
    }
  },{
    "@type": "Question",
    "name": "How much weight can a person lose after Bariatric Surgery?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Most patients lose around 50–70% of their excess weight within the first 12–18 months after surgery. The exact results depend on the type of procedure, lifestyle changes, and follow-up care provided by a experienced Bariatric Surgeon in <?php echo htmlspecialchars($location); ?>."
    }
  },{
    "@type": "Question",
    "name": "Is Bariatric Surgery safe?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, bariatric surgery is generally considered safe when performed by an experienced and qualified surgeon. Choosing a specialist who performs Bariatric Surgery in <?php echo htmlspecialchars($location); ?> using modern surgical techniques can significantly reduce risks and improve outcomes."
    }
  },{
    "@type": "Question",
    "name": "How long does it take to recover after Bariatric Surgery?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Recovery time varies depending on the procedure and the patient’s overall health. Most patients can return to light activities within 1–2 weeks, while full recovery may take a few weeks. Proper guidance from a experienced Bariatric Surgeon in <?php echo htmlspecialchars($location); ?> helps ensure a smooth recovery."
    }
  },{
    "@type": "Question",
    "name": "Will I need to follow a special diet after Bariatric Surgery?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, patients need to follow a structured diet plan after surgery. The diet usually starts with liquids and gradually progresses to soft and solid foods. Nutritional guidance is an important part of the recovery process after Bariatric Surgery in <?php echo htmlspecialchars($location); ?>."
    }
  },{
    "@type": "Question",
    "name": "Can Bariatric Surgery help improve other health conditions?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, bariatric surgery can significantly improve or even resolve several obesity-related conditions such as type 2 diabetes, high blood pressure, sleep apnea, and joint pain. Many patients undergoing Bariatric Surgery in <?php echo htmlspecialchars($location); ?> experience improved overall health and quality of life."
    }
  },{
    "@type": "Question",
    "name": "Why choose Dr. Arush Sabharwal for Bariatric Surgery in <?php echo htmlspecialchars($location); ?>?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Dr. Arush Sabharwal is recognized as a experienced Bariatric Surgeon in <?php echo htmlspecialchars($location); ?> because of his extensive experience in treating obesity and performing advanced weight loss procedures. With more than 15 years of experience, he specializes in modern and minimally invasive techniques that support safe surgery and faster recovery."
    }
  }]
}
</script>
    
</head>
<body class="min-h-screen bg-white text-gray-900 pt-20">
    <!-- NAVBAR -->
    <?php
if (!isset($path_prefix)) {
    $path_prefix = '../';
}
include __DIR__ . '/../includes/header.php';
?>
    <!-- HERO SECTION -->
    <section class="relative h-[500px] flex items-center bg-gray-900 text-white overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="<?php echo $path_prefix; ?>assets/scod/Bariatric Surgery.webp"
                alt="Bariatric Surgery" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-scod/95 via-scod/30 to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl observe-animate" data-animation="fade-in-left">
                <div
                    class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full mb-6 border border-white/20">
                    <i data-feather="activity" class="w-5 h-5 text-emerald-300"></i>
                    <span class="text-sm font-bold tracking-wide uppercase">Advanced Metabolic Care</span>
                </div>
                <h1 class="text-4xl text-white md:text-6xl font-bold mb-6 leading-tight">Dr. Arush Sabharwal:<br><span
                        class="text-emerald-300">Bariatric Surgeon in <?php echo htmlspecialchars($location); ?></span></h1>
                <p class="text-lg md:text-xl text-blue-100 mb-8 leading-relaxed font-light">Expert surgical solutions
                    for sustainable weight loss, diabetes remission, and PCOD management. Reclaim your health with
                    minimally invasive precision.</p>
                <div class="flex flex-col sm:flex-row gap-5">
                    <a href="<?php echo $path_prefix; ?>contact.php"
                        class="bg-white text-scod px-8 py-3 rounded-full font-bold text-base hover:bg-gray-100 transition-all shadow-lg flex items-center justify-center space-x-2"><i
                            data-feather="calendar" class="w-5 h-5"></i><span>Book Assessment</span></a>
                    <a href="<?php echo $path_prefix; ?>resources.php"
                        class="bg-transparent border-2 border-white/30 backdrop-blur-sm text-white px-8 py-3 rounded-full font-bold text-base hover:bg-white/10 transition-all flex items-center justify-center space-x-2"><i
                            data-feather="download" class="w-5 h-5"></i><span>Pre-Op Checklist</span></a>
                </div>
            </div>
        </div>
    </section>
    <!-- OVERVIEW SECTION -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="observe-animate" data-animation="fade-in-left">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="h-px w-10 bg-scod"></div><span
                            class="uppercase tracking-widest text-sm font-bold text-scod">Overview</span>
                    </div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6 leading-tight">What is <br><span
                            class="text-scod">Bariatric Surgery?</span></h2>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">Bariatric surgery, often referred to as weight loss surgery, involves making changes to your digestive system to help you lose weight. It is not just about reducing the size of the stomach; it involves complex metabolic changes that affect hunger hormones and insulin sensitivity. Bariatric Surgery in <?php echo htmlspecialchars($location); ?> has become an advanced and widely available treatment option for people struggling with severe obesity and related health conditions.</p>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">These procedures are performed when diet and exercise haven't worked or when you have serious health problems because of your weight. At SCOD, we view surgery as a powerful tool that, when combined with lifestyle changes, offers the best chance for long-term weight management and disease resolution.</p>
                    <div class="flex items-center space-x-8 text-gray-800 font-medium">
                        <div class="flex items-center space-x-2"><i data-feather="check"
                                class="text-emerald-500 w-5 h-5"></i><span>Minimally Invasive</span></div>
                        <div class="flex items-center space-x-2"><i data-feather="check"
                                class="text-emerald-500 w-5 h-5"></i><span>Evidence Based</span></div>
                        <div class="flex items-center space-x-2"><i data-feather="check"
                                class="text-emerald-500 w-5 h-5"></i><span>Life Changing</span></div>
                    </div>
                </div>
                <div class="relative observe-animate" data-animation="scale-in">
                    <div class="rounded-2xl overflow-hidden shadow-2xl border-8 border-gray-50">
                        <img src="<?php echo $path_prefix; ?>assets/scod/b461ecb8-4def-4ef8-a9d6-45e3326bc646.png"
                            alt="Medical Consultation" class="w-full h-auto object-cover">
                    </div>
                    <div
                        class="absolute -bottom-6 -left-6 bg-white p-6 rounded-xl shadow-xl border border-gray-100 max-w-xs hidden md:block">
                        <p class="text-scod font-bold text-4xl mb-1">15+</p>
                        <p class="text-gray-600 text-sm">Years of experience in transforming lives through metabolic
                            surgery.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- WHO IS A CANDIDATE -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-bold text-gray-900">Who is a <span class="text-scod">Candidate?</span></h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Bariatric Surgery in <?php echo htmlspecialchars($location); ?> is a life-saving medical intervention
                    for those struggling with obesity-related conditions.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="rounded-2xl bg-white border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group observe-animate">
                    <div class="h-48 overflow-hidden relative"><img
                            src="<?php echo $path_prefix; ?>assets/scod/treatment/Obesity Class II & III.webp" alt="Obesity"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-6 text-xl font-bold text-white mb-0">Obesity Class II & III
                        </h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 leading-relaxed">BMI ≥35 with comorbidities or BMI ≥40 regardless of
                            health status.</p>
                    </div>
                </div>
                <div
                    class="rounded-2xl bg-white border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group observe-animate delay-100">
                    <div class="h-48 overflow-hidden relative"><img src="<?php echo $path_prefix; ?>assets/scod/treatment/Type 2 Diabetes.webp"
                            alt="Diabetes"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-6 text-xl font-bold text-white mb-0">Type 2 Diabetes</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 leading-relaxed">Uncontrolled blood sugar despite medication, targeting
                            remission.</p>
                    </div>
                </div>
                <div
                    class="rounded-2xl bg-white border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group observe-animate delay-200">
                    <div class="h-48 overflow-hidden relative"><img
                            src="https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=600&q=80"
                            alt="PCOD"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-6 text-xl font-bold text-white mb-0">PCOD / PCOS</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 leading-relaxed">Hormonal imbalances and infertility issues related to
                            excess weight.</p>
                    </div>
                </div>
                <!-- More items... -->
                <div
                    class="rounded-2xl bg-white border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group observe-animate">
                    <div class="h-48 overflow-hidden relative"><img
                            src="https://images.unsplash.com/photo-1520206183501-b80df61043c2?auto=format&fit=crop&w=600&q=80"
                            alt="Sleep Apnea"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-6 text-xl font-bold text-white mb-0">Sleep Apnea</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 leading-relaxed">Obstructive sleep apnea requiring CPAP or causing
                            severe fatigue.</p>
                    </div>
                </div>
                <div
                    class="rounded-2xl bg-white border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group observe-animate delay-100">
                    <div class="h-48 overflow-hidden relative"><img
                            src="https://images.unsplash.com/photo-1628348068343-c6a848d2b6dd?auto=format&fit=crop&w=600&q=80"
                            alt="Hypertension"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-6 text-xl font-bold text-white mb-0">Hypertension</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 leading-relaxed">High blood pressure resistant to standard medical
                            therapy.</p>
                    </div>
                </div>
                <div
                    class="rounded-2xl bg-white border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group observe-animate delay-200">
                    <div class="h-48 overflow-hidden relative"><img src="<?php echo $path_prefix; ?>assets/scod/treatment/Joint Pain.webp"
                            alt="Joint Pain"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-6 text-xl font-bold text-white mb-0">Joint Pain</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 leading-relaxed">Osteoarthritis aggravated by excess weight load on
                            joints.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- SURGICAL OPTIONS BOXES -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="uppercase tracking-widest text-sm font-bold text-scod">Our Expertise</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Surgical Options for Bariatric Surgery in <span class="text-scod"><?php echo htmlspecialchars($location); ?></span></h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <button type="button"
                    class="procedure-tab text-left rounded-2xl p-6 transition-all duration-300 border-2 bg-blue-50/40 border-scod shadow-lg ring-2 ring-scod/20 flex flex-col justify-between h-full"
                    data-tab="sleeve">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-scod bg-blue-100 px-3 py-1 rounded-full mb-3">Restrictive Gold Standard</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Gastric Sleeve (LSG)</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Removes ~80% of the stomach to limit portion size and suppress hunger hormones naturally.</p>
                    </div>
                </button>
                <button type="button"
                    class="procedure-tab text-left rounded-2xl p-6 transition-all duration-300 border-2 bg-white border-gray-200 hover:border-scod hover:shadow-md flex flex-col justify-between h-full"
                    data-tab="rygb">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-scod bg-blue-50 px-3 py-1 rounded-full mb-3">Metabolic Gold Standard</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Gastric Bypass (RYGB)</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Creates a small stomach pouch and reroutes the intestine for strong diabetes and reflux control.</p>
                    </div>
                </button>
                <button type="button"
                    class="procedure-tab text-left rounded-2xl p-6 transition-all duration-300 border-2 bg-white border-gray-200 hover:border-scod hover:shadow-md flex flex-col justify-between h-full"
                    data-tab="mgb">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-scod bg-blue-50 px-3 py-1 rounded-full mb-3">Single Anastomosis</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Mini Gastric Bypass</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Streamlined bypass with shorter operating time and high long-term weight loss efficacy.</p>
                    </div>
                </button>
                <button type="button"
                    class="procedure-tab text-left rounded-2xl p-6 transition-all duration-300 border-2 bg-white border-gray-200 hover:border-scod hover:shadow-md flex flex-col justify-between h-full"
                    data-tab="revision">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-scod bg-blue-50 px-3 py-1 rounded-full mb-3">Corrective Care</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Revisional Surgery</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Restorative procedures to address weight regain or complications after an earlier bariatric surgery.</p>
                    </div>
                </button>
            </div>
        </div>
    </section>
    <!-- DOCTOR PROFILE SECTION -->
    <section class="py-16 bg-gray-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 relative">
                    <div
                        class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white h-[400px] lg:h-[500px] z-10">
                        <img src="<?php echo $path_prefix; ?>assets/scod/dr-arush-final-image.png"
                            alt="Dr. Arush Sabharwal" class="w-full h-full object-cover object-top">
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="h-px w-12 bg-scod"></div><span
                            class="text-scod font-bold tracking-widest uppercase text-sm">Meet The Surgeon</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">Dr. Arush Sabharwal: Leading Bariatric Surgeon in <?php echo htmlspecialchars($location); ?></h2>
                    <h3 class="text-xl text-gray-500 font-medium mb-8 border-l-4 border-scod pl-4">Chairman & Chief
                        Surgeon, SCOD</h3>
                    <p class="text-gray-600 leading-relaxed mb-6 text-lg">Dr. Arush Sabharwal is a highly experienced Bariatric Surgeon in <?php echo htmlspecialchars($location); ?> NCR with more than 15 years of expertise in the treatment of obesity and metabolic disorders. He specializes in advanced weight loss procedures designed to help patients achieve long-term and sustainable results. With a strong focus on safety, precision, and patient well-being, he has helped many individuals manage severe obesity and improve their overall health through modern bariatric treatments.
                    </p>
                    <blockquote class="text-xl font-medium text-gray-800 italic mb-8 relative z-10">"My mission is not
                        just to perform surgery, but to partner with patients in their journey towards a healthier, more
                        active life."</blockquote>
                    <a href="<?php echo $path_prefix; ?>about.php"
                        class="inline-flex items-center space-x-2 bg-scod text-white px-8 py-4 rounded-full font-bold hover:bg-blue-700 transition-all shadow-lg"><span>View
                            Full Profile</span><i data-feather="arrow-right" class="w-4 h-4"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!-- NEW: BEFORE/AFTER GALLERY -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-bold text-gray-900">Patient <span class="text-scod">Transformations</span></h2>
                <p class="text-gray-600 mt-2">Real results from our bariatric surgery patients.</p>
            </div>
            <!-- Simple JS Gallery -->
            <div class="relative max-w-4xl mx-auto">
                <div id="gallery-container"
                    class="grid grid-cols-1 md:grid-cols-2 gap-6 transition-opacity duration-500">
                    <!-- Populated by JS -->
                </div>
                <div class="flex justify-center mt-8 gap-4">
                    <button id="gallery-prev"
                        class="p-3 rounded-full bg-gray-100 hover:bg-blue-100 text-gray-600 hover:text-scod transition-all"><i
                            data-feather="chevron-left" class="w-6 h-6"></i></button>
                    <div id="gallery-label" class="py-2 px-6 bg-gray-50 rounded-full font-bold text-gray-800"></div>
                    <button id="gallery-next"
                        class="p-3 rounded-full bg-gray-100 hover:bg-blue-100 text-gray-600 hover:text-scod transition-all"><i
                            data-feather="chevron-right" class="w-6 h-6"></i></button>
                </div>
            </div>
        </div>
    </section>
    <!-- PATIENT TESTIMONIALS (Slider) -->
    <section class="py-12 bg-gray-50 overflow-hidden" id="testimonials-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
                <div class="text-left">
                    <span class="uppercase tracking-widest text-sm font-bold text-scod">Success Stories</span>
                    <h2 class="text-4xl font-bold text-gray-900 mt-2">Real Stories, <span class="text-scod">Real
                            Results</span></h2>
                </div>
                <div class="flex flex-col items-end gap-4">
                    <div class="flex items-center gap-3">
                        <button id="testimonials-prev-btn"
                            class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-scod hover:text-white hover:border-scod transition-all duration-300 shadow-sm bg-white"><i
                                data-feather="chevron-left" class="w-5 h-5"></i></button>
                        <button id="testimonials-next-btn"
                            class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-scod hover:text-white hover:border-scod transition-all duration-300 shadow-sm bg-white"><i
                                data-feather="chevron-right" class="w-5 h-5"></i></button>
                    </div>
                    <a href="<?php echo $path_prefix; ?>resources.php"
                        class="inline-flex items-center space-x-2 text-scod font-bold hover:text-blue-700 transition-colors"><span>View
                            All Stories</span><i data-feather="arrow-right" class="w-4 h-4"></i></a>
                </div>
            </div>
            <div class="-mx-4 overflow-hidden px-4 md:px-0">
                <div id="testimonials-slider"
                    class="flex transition-transform duration-500 ease-out cursor-grab active:cursor-grabbing">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>
    </section>

    <!-- Getting to SCOD Clinic -->
    <?php
    $travel_guidance = [
        'adarsh-nagar' => [
            'drive' => 'Take Ring Road / Outer Ring Road via Dhaula Kuan and Rao Tula Ram Marg, ~40–45 mins (23 km) to Block D, Vasant Vihar.',
            'metro' => 'Yellow Line from Adarsh Nagar to Hauz Khas, interchange to Magenta Line directly to Vasant Vihar Metro Station, followed by a 5-min auto ride.'
        ],
        'badarpur' => [
            'drive' => 'Take Outer Ring Road via Kalkaji, Nehru Place, and IIT Flyover toward Munirka Marg, ~35–40 mins (19 km) to Vasant Vihar.',
            'metro' => 'Violet Line from Badarpur Border to Kalkaji Mandir, interchange to Magenta Line directly to Vasant Vihar Metro Station, then a 5-min cab/auto.'
        ],
        'bawana' => [
            'drive' => 'Take UER-II / Outer Ring Road via Peeragarhi and Dhaula Kuan onto Rao Tula Ram Marg, ~55–65 mins (34 km) to Vasant Vihar.',
            'metro' => 'Yellow Line from Samaypur Badli to Hauz Khas, interchange to Magenta Line to Vasant Vihar Metro Station, followed by a 5-min auto ride.'
        ],
        'bijwasan' => [
            'drive' => 'Take Najafgarh–Bijwasan Road via NH-48 (Delhi–Gurugram Expressway) and Mahipalpur, ~20–25 mins (11 km) to Paschimi Marg, Vasant Vihar.',
            'metro' => 'Magenta Line from Terminal 1 IGI Airport / Palam directly to Vasant Vihar Metro Station, followed by a 5-minute cab or auto ride.'
        ],
        'burari' => [
            'drive' => 'Take Outer Ring Road / Ring Road south via Majnu Ka Tila, ISBT, and Dhaula Kuan, ~45–55 mins (26 km) to Block D, Vasant Vihar.',
            'metro' => 'Pink Line / Yellow Line via Azadpur and Hauz Khas, interchange to Magenta Line to Vasant Vihar Metro Station, then a 5-min auto ride.'
        ],
        'chandni-chowk' => [
            'drive' => 'Take Netaji Subhash Marg via India Gate, Teen Murti Marg, and Shanti Path to Rao Tula Ram Marg, ~30–35 mins (14 km) to Vasant Vihar.',
            'metro' => 'Yellow Line from Chandni Chowk to Hauz Khas, interchange to Magenta Line to Vasant Vihar Metro Station, followed by a 5-min auto ride.'
        ],
        'chhatarpur' => [
            'drive' => 'Take Mehrauli–Mahipalpur Road or Aurobindo Marg via Andheria Mod and Nelson Mandela Marg, ~20–25 mins (9.5 km) to Paschimi Marg.',
            'metro' => 'Yellow Line from Chhatarpur to Hauz Khas (2 stops), interchange to Magenta Line to Vasant Vihar Metro Station, then a 5-min cab or auto.'
        ],
        'deoli' => [
            'drive' => 'Take MB Road and Outer Ring Road via Saket, IIT Flyover, and Munirka, ~25–30 mins (12 km) to Block D, Vasant Vihar.',
            'metro' => 'Yellow Line from Saket to Hauz Khas (1 stop), interchange to Magenta Line directly to Vasant Vihar Metro Station, then a 5-min auto.'
        ],
        'dwarka' => [
            'drive' => 'Take Dwarka Road / UER-II to NH-48 via Mahipalpur and Rao Tula Ram Marg, ~25–30 mins (14 km) to our Vasant Vihar clinic.',
            'metro' => 'Direct Magenta Line from Janakpuri West / Dabri Mor / Palam straight to Vasant Vihar Metro Station, followed by a 5-minute auto or cab.'
        ],
        'gandhi-nagar' => [
            'drive' => 'Take Ring Road via ITO, Sarai Kale Khan, AIIMS, and Bhikaji Cama Place, ~35–40 mins (18 km) to Paschimi Marg, Vasant Vihar.',
            'metro' => 'Pink Line from East Azad Nagar / Krishna Nagar to South Extension, or Blue/Yellow Line via Hauz Khas to Vasant Vihar Metro Station.'
        ],
        'gokal-puri' => [
            'drive' => 'Take Wazirabad Road and Ring Road via Sarai Kale Khan, AIIMS, and Moti Bagh, ~45–55 mins (25 km) to Block D, Vasant Vihar.',
            'metro' => 'Pink Line from Gokulpuri to Durgabai Deshmukh South Campus or Hauz Khas interchange onto Magenta Line to Vasant Vihar Metro Station.'
        ],
        'janakpuri' => [
            'drive' => 'Take Pankha Road / Jail Road to Ring Road via Dhaula Kuan and Moti Bagh, ~25–30 mins (13.5 km) to Paschimi Marg, Vasant Vihar.',
            'metro' => 'Direct Magenta Line from Janakpuri West / Janakpuri East straight to Vasant Vihar Metro Station (no interchanges), then a 5-min auto.'
        ],
        'jangpura' => [
            'drive' => 'Take Lala Lajpat Rai Marg and Ring Road via AIIMS and Bhikaji Cama Place, ~20–25 mins (10.5 km) to Block D, Vasant Vihar.',
            'metro' => 'Violet Line from Jangpura to Kalkaji Mandir, interchange to Magenta Line to Vasant Vihar Metro Station, followed by a 5-min cab/auto.'
        ],
        'kalkaji' => [
            'drive' => 'Take Outer Ring Road via Nehru Place, Chirag Delhi, IIT Flyover, and Munirka, ~22–28 mins (11.5 km) to Paschimi Marg, Vasant Vihar.',
            'metro' => 'Direct Magenta Line from Kalkaji Mandir straight to Vasant Vihar Metro Station (5 stops), followed by a 5-minute cab or auto ride.'
        ],
        'karawal-nagar' => [
            'drive' => 'Take Karawal Nagar Road to Ring Road via ISBT, AIIMS, and Dhaula Kuan, ~50–60 mins (29 km) to Block D, Vasant Vihar.',
            'metro' => 'Pink Line from Shiv Vihar / Johri Enclave to Hauz Khas / South Campus, then Magenta Line to Vasant Vihar Metro Station (5-min auto).'
        ],
        'karol-bagh' => [
            'drive' => 'Take Ridge Road / Sardar Patel Marg via Dhaula Kuan and Rao Tula Ram Marg, ~25–30 mins (12.5 km) to Block D, Vasant Vihar.',
            'metro' => 'Blue Line from Karol Bagh to Janakpuri West or Rajiv Chowk (Yellow Line to Hauz Khas), then Magenta Line to Vasant Vihar Metro Station.'
        ],
        'kirari' => [
            'drive' => 'Take Rohtak Road / Outer Ring Road via Peeragarhi, Maya Puri, and Dhaula Kuan, ~45–55 mins (26 km) to Vasant Vihar.',
            'metro' => 'Green Line from Nangloi / Peeragarhi to Punjabi Bagh West, then Pink/Magenta Line to Vasant Vihar Metro Station (5-min auto).'
        ],
        'malviya-nagar' => [
            'drive' => 'Take Outer Ring Road via Panchsheel, IIT Flyover, and Munirka, ~15–18 mins (7.5 km) to Paschimi Marg, Vasant Vihar.',
            'metro' => 'Yellow Line from Malviya Nagar to Hauz Khas (1 stop), interchange to Magenta Line directly to Vasant Vihar Metro Station (3 stops).'
        ],
        'matiala' => [
            'drive' => 'Take Dwarka Sector 1–9 Road to NH-48 via Mahipalpur and Rao Tula Ram Marg, ~30–35 mins (16 km) to Block D, Vasant Vihar.',
            'metro' => 'Blue Line from Dwarka Mor to Janakpuri West, interchange to Magenta Line directly to Vasant Vihar Metro Station (5-min auto).'
        ],
        'mehrauli' => [
            'drive' => 'Take Mehrauli–Mahipalpur Road via Vasant Kunj and Nelson Mandela Marg, ~15–20 mins (7.8 km) to Paschimi Marg, Vasant Vihar.',
            'metro' => 'Yellow Line from Qutab Minar / Chhatarpur to Hauz Khas, interchange to Magenta Line to Vasant Vihar Metro Station (5-min cab/auto).'
        ],
        'model-town' => [
            'drive' => 'Take Ring Road via Azadpur, Punjabi Bagh, and Dhaula Kuan onto Rao Tula Ram Marg, ~35–45 mins (20 km) to Vasant Vihar.',
            'metro' => 'Yellow Line from Model Town to Hauz Khas, interchange to Magenta Line directly to Vasant Vihar Metro Station, then a 5-min auto.'
        ],
        'mundka' => [
            'drive' => 'Take NH-9 and Outer Ring Road via Peeragarhi and Dhaula Kuan, ~45–55 mins (27 km) to Block D, Vasant Vihar.',
            'metro' => 'Green Line from Mundka to Punjabi Bagh West, interchange via Pink Line / Janakpuri West to Magenta Line to Vasant Vihar Metro Station.'
        ],
        'najafgarh' => [
            'drive' => 'Take Najafgarh–Kapashera Road or Dwarka Expressway via Mahipalpur and NH-48, ~35–45 mins (21 km) to Vasant Vihar.',
            'metro' => 'Grey Line from Najafgarh to Dwarka, Blue Line to Janakpuri West, then direct Magenta Line to Vasant Vihar Metro Station.'
        ],
        'nangloi-jat' => [
            'drive' => 'Take Outer Ring Road via Peeragarhi, Janakpuri, and Dhaula Kuan onto Rao Tula Ram Marg, ~40–45 mins (22 km) to Vasant Vihar.',
            'metro' => 'Green Line from Nangloi to Peeragarhi / Punjabi Bagh West, then connect to Magenta Line directly to Vasant Vihar Metro Station.'
        ],
        'narela' => [
            'drive' => 'Take NH-44 (GT Karnal Road) and Outer Ring Road via Azadpur and Dhaula Kuan, ~55–65 mins (36 km) to Vasant Vihar.',
            'metro' => 'Yellow Line from Samaypur Badli / Jahangirpuri to Hauz Khas, interchange to Magenta Line to Vasant Vihar Metro Station (5-min auto).'
        ],
        'patel-nagar' => [
            'drive' => 'Take Patel Road and Ring Road via Naraina and Dhaula Kuan onto Rao Tula Ram Marg, ~22–28 mins (11.5 km) to Vasant Vihar.',
            'metro' => 'Blue Line from Patel Nagar to Janakpuri West (or Rajiv Chowk to Hauz Khas), then Magenta Line to Vasant Vihar Metro Station.'
        ],
        'patparganj' => [
            'drive' => 'Take NH-24 and Ring Road via Sarai Kale Khan, AIIMS, and Bhikaji Cama Place, ~35–40 mins (19 km) to Block D, Vasant Vihar.',
            'metro' => 'Pink Line from IP Extension / Mandawali to South Extension / Durgabai Deshmukh South Campus, followed by a 10-min cab to Vasant Vihar.'
        ],
        'rajouri-garden' => [
            'drive' => 'Take Ring Road south via Mayapuri, Naraina, and Dhaula Kuan onto Rao Tula Ram Marg, ~22–28 mins (12.5 km) to Vasant Vihar.',
            'metro' => 'Pink Line from Rajouri Garden to Durgabai Deshmukh South Campus (or Blue Line to Janakpuri West + Magenta Line to Vasant Vihar).'
        ],
        'rohini' => [
            'drive' => 'Take Outer Ring Road via Peeragarhi, Dhaula Kuan, and Rao Tula Ram Marg, ~40–45 mins (23 km) to Block D, Vasant Vihar.',
            'metro' => 'Red Line from Rohini West / Rithala to Netaji Subhash Place, Pink Line to South Campus, or Yellow/Magenta Line to Vasant Vihar.'
        ],
        'sadar-bazar' => [
            'drive' => 'Take Desh Bandhu Gupta Road and Sardar Patel Marg via Dhaula Kuan, ~28–35 mins (13.5 km) to Paschimi Marg, Vasant Vihar.',
            'metro' => 'Yellow Line from New Delhi / Chawri Bazar to Hauz Khas, interchange to Magenta Line to Vasant Vihar Metro Station (5-min auto).'
        ],
        'shahdara' => [
            'drive' => 'Take GT Road and Ring Road via ITO, AIIMS, and Bhikaji Cama Place, ~40–45 mins (22 km) to Block D, Vasant Vihar.',
            'metro' => 'Red Line from Shahdara to Kashmere Gate, Yellow Line to Hauz Khas, then Magenta Line directly to Vasant Vihar Metro Station.'
        ],
        'shakur-basti' => [
            'drive' => 'Take Ring Road via Punjabi Bagh, Rajouri Garden, and Dhaula Kuan, ~30–35 mins (17 km) to Block D, Vasant Vihar.',
            'metro' => 'Green Line from Shakurpur / Punjabi Bagh to Janakpuri West via Rajouri Garden, then Magenta Line directly to Vasant Vihar Metro Station.'
        ],
        'shalimar-bagh' => [
            'drive' => 'Take Ring Road south via Netaji Subhash Place, Punjabi Bagh, and Dhaula Kuan, ~35–40 mins (19.5 km) to Vasant Vihar.',
            'metro' => 'Pink Line from Shalimar Bagh directly to Durgabai Deshmukh South Campus, followed by an 8–10 minute cab or auto to Vasant Vihar.'
        ],
        'vikaspuri' => [
            'drive' => 'Take Outer Ring Road / Jail Road via Janakpuri and Dhaula Kuan onto Rao Tula Ram Marg, ~28–35 mins (16 km) to Vasant Vihar.',
            'metro' => 'Blue Line from Tilak Nagar / Janakpuri West, interchange to Magenta Line directly to Vasant Vihar Metro Station (5-min auto).'
        ],
        'vishwas-nagar' => [
            'drive' => 'Take Vikas Marg and Ring Road via Sarai Kale Khan, AIIMS, and Bhikaji Cama Place, ~35–42 mins (20 km) to Vasant Vihar.',
            'metro' => 'Pink Line from Karkardooma Court to South Extension / South Campus, or Blue/Magenta Line to Vasant Vihar Metro Station.'
        ],
        'yamuna-vihar' => [
            'drive' => 'Take Wazirabad Road and Ring Road via ISBT, AIIMS, and Moti Bagh, ~45–50 mins (24 km) to Block D, Vasant Vihar.',
            'metro' => 'Pink Line from Maujpur–Babarpur / Jafrabad to Durgabai Deshmukh South Campus, followed by an 8–10 minute cab or auto to Vasant Vihar.'
        ]
    ];
    $default_route = [
        'drive' => 'Easy road access via Ring Road, Outer Ring Road, or NH-48 to Rao Tula Ram Marg and Paschimi Marg, Block D, Vasant Vihar.',
        'metro' => 'Magenta Line directly to Vasant Vihar Metro Station (Gate 2) or Munirka Metro Station, followed by a quick 5-minute cab or auto ride.'
    ];
    $route_info = isset($travel_guidance[$slug]) ? $travel_guidance[$slug] : $default_route;
    ?>
    <section class="py-16 bg-[#fdfaf5] border-t border-gray-100" id="getting-to-clinic">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Getting to SCOD Clinic from <span class="text-scod"><?php echo htmlspecialchars($location); ?></span>
                </h2>
                <p class="text-gray-600 mt-3 text-base md:text-lg leading-relaxed">
                    SCOD Clinic is located at 87, Paschimi Marg, Block D, Vasant Vihar, New Delhi – 110057. Travel guidance for your consultation and procedure day:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <!-- Card 1: Driving Route & Real Distance -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-scod flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5z" />
                                <circle cx="7.5" cy="17.5" r="1.5" />
                                <circle cx="16.5" cy="17.5" r="1.5" />
                            </svg>
                        </div>
                        <h3 class="text-base md:text-lg font-bold text-gray-900">Driving Route &amp; Real Distance</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        From <?php echo htmlspecialchars($location); ?>: <?php echo htmlspecialchars($route_info['drive']); ?>
                    </p>
                </div>

                <!-- Card 2: Transit & Metro Details -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-scod flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="4" y="3" width="16" height="14" rx="3" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16M8 17l-2 4m10-4l2 4" />
                                <circle cx="8.5" cy="14" r="1" />
                                <circle cx="15.5" cy="14" r="1" />
                            </svg>
                        </div>
                        <h3 class="text-base md:text-lg font-bold text-gray-900">Transit &amp; Metro Details</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        <?php echo htmlspecialchars($route_info['metro']); ?>
                    </p>
                </div>

                <!-- Card 3: Parking & Accessibility -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 font-extrabold text-sm">
                            P
                        </div>
                        <h3 class="text-base md:text-lg font-bold text-gray-900">Parking &amp; Accessibility</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Convenient on-site patient parking near Block D, Paschimi Marg with step-free ground-level entry.
                    </p>
                </div>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row sm:items-center gap-4">
                <a href="https://maps.app.goo.gl/g8LvvV2SuTfJihyJ6" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 bg-scod hover:bg-blue-700 text-white font-bold text-sm px-6 py-3.5 rounded-full shadow-md transition-all">
                    <i data-feather="arrow-right" class="w-4 h-4"></i>
                    <span>Open Clinic on Google Maps for Turn-by-Turn Navigation</span>
                </a>
                <span class="text-sm text-gray-500">Step-free ground-level access available at the clinic entrance.</span>
            </div>
        </div>
    </section>

    <!-- Planning Your Visits -->
    <?php
    $local_metro_stations = [
        'adarsh-nagar' => 'Adarsh Nagar & Azadpur (Yellow Line)',
        'badarpur' => 'Badarpur Border & Tughlakabad (Violet Line)',
        'bawana' => 'Samaypur Badli & Rithala (Yellow & Red Lines)',
        'bijwasan' => 'Dwarka Sector 21 & IGI Terminal 1 (Airport / Magenta Line)',
        'burari' => 'Majlis Park & Jahangirpuri (Pink & Yellow Lines)',
        'chandni-chowk' => 'Chandni Chowk & Chawri Bazar (Yellow Line)',
        'chhatarpur' => 'Chhatarpur & Qutab Minar (Yellow Line)',
        'deoli' => 'Saket & Tughlakabad (Yellow & Violet Lines)',
        'dwarka' => 'Dwarka Mor, Dwarka Sector 10 & Dabri Mor (Blue & Magenta Lines)',
        'gandhi-nagar' => 'East Azad Nagar & Shastri Park (Pink & Red Lines)',
        'gokal-puri' => 'Gokulpuri & Johri Enclave (Pink Line)',
        'janakpuri' => 'Janakpuri West & Janakpuri East (Magenta & Blue Lines)',
        'jangpura' => 'Jangpura & Lajpat Nagar (Violet & Pink Lines)',
        'kalkaji' => 'Kalkaji Mandir & Nehru Enclave (Magenta & Violet Lines)',
        'karawal-nagar' => 'Shiv Vihar & Johri Enclave (Pink Line)',
        'karol-bagh' => 'Karol Bagh & Jhandewalan (Blue Line)',
        'kirari' => 'Nangloi & Mundka (Green Line)',
        'malviya-nagar' => 'Malviya Nagar & Hauz Khas (Yellow & Magenta Lines)',
        'matiala' => 'Dwarka Mor & Nawada (Blue Line)',
        'mehrauli' => 'Qutab Minar & Chhatarpur (Yellow Line)',
        'model-town' => 'Model Town & Azadpur (Yellow Line)',
        'mundka' => 'Mundka & Mundka Industrial Area (Green Line)',
        'najafgarh' => 'Najafgarh & Dhansa Bus Stand (Grey Line)',
        'nangloi-jat' => 'Nangloi & Nangloi Railway Station (Green Line)',
        'narela' => 'Samaypur Badli & Jahangirpuri (Yellow Line)',
        'patel-nagar' => 'Patel Nagar & Shadipur (Blue Line)',
        'patparganj' => 'IP Extension & Mandawali West Vinod Nagar (Pink Line)',
        'rajouri-garden' => 'Rajouri Garden (Blue & Pink Lines)',
        'rohini' => 'Rohini West, Rohini East & Rithala (Red Line)',
        'sadar-bazar' => 'Tis Hazari & RK Ashram Marg (Red & Blue Lines)',
        'shahdara' => 'Shahdara & Welcome (Red & Pink Lines)',
        'shakur-basti' => 'Shakurpur & Punjabi Bagh West (Pink & Green Lines)',
        'shalimar-bagh' => 'Shalimar Bagh (Pink Line)',
        'vikaspuri' => 'Janakpuri West & Tilak Nagar (Blue & Magenta Lines)',
        'vishwas-nagar' => 'Karkardooma & Karkardooma Court (Blue & Pink Lines)',
        'yamuna-vihar' => 'Maujpur–Babarpur & Jafrabad (Pink Line)'
    ];
    $nearby_metro = isset($local_metro_stations[$slug]) ? $local_metro_stations[$slug] : 'Vasant Vihar & Munirka (Magenta Line)';
    ?>
    <section class="py-16 bg-gradient-to-b from-slate-50 to-blue-50/40 border-t border-gray-100" id="planning-your-visits">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl">
                <span class="uppercase tracking-widest text-xs md:text-sm font-bold text-rose-700">Planning Your Visits</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight mt-2">
                    Planning Your Visits From <span class="text-scod"><?php echo htmlspecialchars($location); ?></span>
                </h2>
                <p class="text-gray-600 mt-4 text-base md:text-lg leading-relaxed">
                    One medical evaluation, your procedure stay, a first-week follow-up to check healing and nutrition, then scheduled progress reviews through the first year — all at SCOD Clinic, Vasant Vihar. Metro stations near <?php echo htmlspecialchars($location); ?>: <?php echo htmlspecialchars($nearby_metro); ?>.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 mt-10">
                <!-- Item 1 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-white shadow-md border border-gray-100 flex items-center justify-center text-rose-700 mb-3">
                        <i data-feather="search" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-gray-900 leading-snug">Evaluation<br>Before Any Plan</p>
                </div>

                <!-- Item 2 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-white shadow-md border border-gray-100 flex items-center justify-center text-rose-700 mb-3">
                        <i data-feather="calendar" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-gray-900 leading-snug">1–2 Day<br>Hospital Stay</p>
                </div>

                <!-- Item 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-white shadow-md border border-gray-100 flex items-center justify-center text-rose-700 mb-3">
                        <i data-feather="user" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-gray-900 leading-snug">Desk Jobs<br>Resume in Days</p>
                </div>

                <!-- Item 4 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-white shadow-md border border-gray-100 flex items-center justify-center text-rose-700 mb-3">
                        <i data-feather="activity" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-gray-900 leading-snug">Reviews Over<br>12 Months</p>
                </div>

                <!-- Item 5 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-white shadow-md border border-gray-100 flex items-center justify-center text-rose-700 mb-3">
                        <i data-feather="clock" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-gray-900 leading-snug">Open Mon–Sat,<br>09:00 – 18:00</p>
                </div>

                <!-- Item 6 -->
                <a href="https://wa.me/918130130489" target="_blank" rel="noopener noreferrer" class="group flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-white shadow-md border border-gray-100 group-hover:border-scod flex items-center justify-center text-rose-700 group-hover:text-scod transition-colors mb-3">
                        <i data-feather="message-circle" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-bold text-gray-900 group-hover:text-scod transition-colors leading-snug">Connect on<br>WhatsApp</p>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-900">Frequently <span class="text-scod">Asked Questions</span></h2>
            </div>
            <div class="space-y-4">
                <div id="faq-container" class="space-y-4">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>
    </section>
    <!-- CONTACT FORM SECTION -->
    <section class="py-12 bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Ready to Start Your <br><span
                            class="text-scod">Journey?</span></h2>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">Take the first step towards a healthier,
                        happier you. Fill out the form to schedule a consultation with Dr. Arush Sabharwal.</p>
                    <div class="space-y-6 mb-8">
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-gray-50 rounded-xl shadow-sm flex items-center justify-center text-scod border border-gray-100">
                                <i data-feather="phone" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Call Us</h4>
                                <a href="tel:+918130130489" class="text-gray-600 hover:text-scod transition-colors">+91
                                    8130130489</a>
                                <p class="text-sm text-gray-400">Mon-Sat, 9am - 6pm</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-gray-50 rounded-xl shadow-sm flex items-center justify-center text-scod border border-gray-100">
                                <i data-feather="mail" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Email Us</h4>
                                <a href="mailto:info@scodclinic.com"
                                    class="text-gray-600 hover:text-scod transition-colors">info@scodclinic.com</a>
                                <p class="text-sm text-gray-400">We reply within 24 hours</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Form with icons inside inputs -->
                <div class="bg-gray-50 rounded-2xl shadow-xl p-8 border border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Request a Consultation</h3>
                    <form acceptCharset="UTF-8" action="https://app.formester.com/forms/vt4kzZ2it/submissions"
                        method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <div class="relative">
                                <i data-feather="user" class="absolute left-3 top-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="text" name="name" required placeholder="John Doe"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-scod focus:border-scod transition-all bg-white">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <div class="relative">
                                    <i data-feather="mail" class="absolute left-3 top-3.5 text-gray-400 w-5 h-5"></i>
                                    <input type="email" name="email" required placeholder="john@example.com"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-scod focus:border-scod transition-all bg-white">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <div class="relative">
                                    <i data-feather="phone" class="absolute left-3 top-3.5 text-gray-400 w-5 h-5"></i>
                                    <input type="tel" name="phone" required placeholder="+91 00000 00000"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-scod focus:border-scod transition-all bg-white">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                            <div class="relative">
                                <i data-feather="message-square"
                                    class="absolute left-3 top-3.5 text-gray-400 w-5 h-5"></i>
                                <textarea name="message" rows="4" placeholder="Tell us about your goals or questions..."
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-scod focus:border-scod transition-all bg-white"></textarea>
                            </div>
                        </div>
                        <?php include __DIR__ . '/../includes/dpdp-form-consent.php'; ?>
                        <button type="submit"
                            class="w-full bg-scod text-white font-bold text-lg py-4 rounded-lg hover:bg-blue-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center space-x-2">
                            <i data-feather="send" class="w-5 h-5"></i>
                            <span>Send Message</span>
                        </button>
                        <p class="text-xs text-gray-500 text-center mt-4">
                            Your information is secure and confidential.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- FOOTER -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script>
        // Data populated from React Component
        const testimonialVideos = [
            { id: 1, title: "Weight Loss Surgery", author: "Mr. Sudesh Gupta", videoId: "R_1SeIg3FaQ", type: "youtube", thumbnail: "https://img.youtube.com/vi/NnSd1zg_Ndk/maxresdefault.jpg", quote: "Mr. Sudesh Gupta shares all the things he is able to do and how much more he enjoys life since having weight loss surgery." },
            { id: 2, title: "Gastric Bypass", author: "Akanksha Bhardwaj", videoId: "u_dbxl4Y7Vs", type: "youtube", thumbnail: "https://img.youtube.com/vi/u_dbxl4Y7Vs/maxresdefault.jpg", quote: "Akanksha Bhardwaj underwent a Gastric Bypass with HDFC ERGO Insurance." },
            { id: 3, title: "Super Obesity Transformation", author: "Mrs. Noor Bano", videoId: "1QnINDPc1WU", type: "youtube", thumbnail: "https://img.youtube.com/vi/1GjE_mEZMBM/maxresdefault.jpg", quote: "Mrs. Noor Bano who fought the battle suffering from Super obesity with Multiple Obesity associated comorbidities." },
            { id: 4, title: "Metabolic Surgery", author: "Mrs. Neetu Aggarwal", videoId: "_IBJ0_YzXog", type: "youtube", thumbnail: "https://img.youtube.com/vi/_IBJ0_YzXog/maxresdefault.jpg", quote: "Mrs. Neetu Aggarwal is a story worth sharing. Before the surgery, her weight was 88 kg with diabetes level very low." },
            { id: 5, title: "Laparoscopic Gastric Sleeve", author: "Mrs. Shabana", videoId: "6Z4eXkmuRJU", type: "youtube", thumbnail: "https://img.youtube.com/vi/6Z4eXkmuRJU/maxresdefault.jpg", quote: "Mrs. Shabana from Roorkee who underwent Laparoscopic Gastric Sleeve." },
            { id: 6, title: "Patient Success Story 1", author: "Verified Patient", videoId: "69539d8dd73a53e69e26a898", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539d8dd73a53e69e26a898/thumbnail-1-0.png", quote: "Witness the life-changing results and incredible journey of our patients who chose health and vitality." },
            { id: 7, title: "Patient Success Story 2", author: "Verified Patient", videoId: "69539d8df3928b38fcf8f0a8", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539d8df3928b38fcf8f0a8/thumbnail-1-0.png", quote: "A remarkable journey of regaining health and confidence through advanced metabolic care." },
            { id: 8, title: "Patient Success Story 3", author: "Verified Patient", videoId: "69539d9415b21a591c0e9cde", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539d9415b21a591c0e9cde/thumbnail-1-0.png", quote: "Sharing the experience of transformation and the support received during the recovery phase." },
            { id: 9, title: "Patient Success Story 4", author: "Verified Patient", videoId: "69539d8ef3928b38fcf8f0cd", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539d8ef3928b38fcf8f0cd/thumbnail-1-0.png", quote: "How specialized bariatric surgery helped overcome long-standing health challenges." },
            { id: 11, title: "Patient Success Story 6", author: "Verified Patient", videoId: "69539d56f3928b38fcf8ec28", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539d56f3928b38fcf8ec28/thumbnail-1-0.png", quote: "Every step of the way was handled with care, from the first consult to post-op follow-ups." },
            { id: 12, title: "Patient Success Story 7", author: "Verified Patient", videoId: "69539d5615b21a591c0e97c5", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539d5615b21a591c0e97c5/thumbnail-1-0.png", quote: "Finding health and wellness again. A heartfelt testimonial of a life transformed." },
            { id: 13, title: "Patient Success Story 8", author: "Verified Patient", videoId: "69539d53d73a53e69e26a3b4", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539d53d73a53e69e26a3b4/thumbnail-1-0.png", quote: "Overcoming obesity and diabetes. A true story of resilience and medical excellence." },
            { id: 14, title: "Patient Success Story 9", author: "Verified Patient", videoId: "69539c6df3928b38fcf8d9dd", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539c6df3928b38fcf8d9dd/thumbnail-1-0.png", quote: "A journey of hope turned into reality. Witness the metabolic transformation that changed everything." },
            { id: 15, title: "Patient Success Story 10", author: "Verified Patient", videoId: "69539cf4d73a53e69e269ca1", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539cf4d73a53e69e269ca1/thumbnail-1-0.png", quote: "Reclaiming vitality and freedom. How our specialized care protocols supported this patient's success." },
            { id: 16, title: "Patient Success Story 11", author: "Verified Patient", videoId: "69539c6dd73a53e69e2691c8", type: "gumlet", thumbnail: "https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69539c6dd73a53e69e2691c8/thumbnail-1-0.png", quote: "Sustainable results and a brand new lifestyle. A powerful account of the SCOD surgical experience." }
        ];
        const awarenessVideos = [
            { id: 1, title: "Big Announcement: Dr. Arush Sabharwal Joins PSRI Hospital | Comprehensive Obesity Clinic", category: "Clinic Update", thumbnail: "https://i.ytimg.com/vi/OVVY-KnABX0/hqdefault.jpg", videoId: "OVVY-KnABX0" },
            { id: 2, title: "Free Weight Loss Surgery? The Truth About Insurance Coverage & Panels", category: "Insurance", thumbnail: "https://i.ytimg.com/vi/5oj6Y9XNn8M/hqdefault.jpg", videoId: "5oj6Y9XNn8M" },
            { id: 3, title: "The Real Cost of Obesity: Bariatric Surgery vs. Lifetime Medicines", category: "Financial", thumbnail: "https://i.ytimg.com/vi/Flciyyru3ho/hqdefault.jpg", videoId: "Flciyyru3ho" },
            { id: 4, title: "What and How to Eat After Bariatric Surgery: Complete Post-Op Nutrition Guide", category: "Post-Op Diet", thumbnail: "https://i.ytimg.com/vi/Pv2GUfa0r5U/hqdefault.jpg", videoId: "Pv2GUfa0r5U" },
            { id: 5, title: "Cigarettes vs. E-Cigarettes & Vaping: The Doctor's Verdict", category: "Health", thumbnail: "https://i.ytimg.com/vi/3nF1VsP7EEI/hqdefault.jpg", videoId: "3nF1VsP7EEI" },
            { id: 6, title: "Changes After Bariatric Surgery: Life-Changing Patient Transformation", category: "Transformation", thumbnail: "https://i.ytimg.com/vi/sAiPiHU7eT4/hqdefault.jpg", videoId: "sAiPiHU7eT4" }
        ];
        const procedures = {
            sleeve: {
                title: "Laparoscopic Sleeve Gastrectomy (LSG)",
                subtitle: "The restrictive gold standard",
                what: "A minimally invasive procedure where approximately 80% of the stomach is removed, leaving a banana-shaped 'sleeve'.",
                how: "It restricts food intake and removes the hunger-hormone (Ghrelin) producing portion of the stomach, significantly reducing appetite.",
                suitability: "Ideal for patients with BMI >30, lower surgical risk profile, or those taking medications that require stomach absorption.",
                recovery: "1-2 nights hospital stay. Return to work in 1-2 weeks. Full recovery in 4 weeks.",
                faqs: [
                    { q: "Is it reversible?", a: "No, the portion of the stomach removed is permanent." },
                    { q: "Will I have dietary restrictions?", a: "Yes, focused on protein and small portions, but most foods can be tolerated over time." }
                ]
            },
            rygb: {
                title: "Roux-en-Y Gastric Bypass (RYGB)",
                subtitle: "The metabolic gold standard",
                what: "Creates a small stomach pouch and bypasses a portion of the small intestine to restrict intake and reduce absorption.",
                how: "Changes gut hormones to promote satiety and suppress hunger while limiting calorie absorption.",
                suitability: "Best for patients with severe acid reflux (GERD) or uncontrolled Type 2 Diabetes.",
                recovery: "2 nights hospital stay. Return to work in 2 weeks. Full recovery in 4-6 weeks.",
                faqs: [
                    { q: "Does it cure diabetes?", a: "It leads to remission in up to 80% of patients, often within days of surgery." },
                    { q: "What is dumping syndrome?", a: "Nausea/dizziness after eating sugar/fats, which acts as a deterrent for unhealthy eating." }
                ]
            },
            mgb: {
                title: "Mini Gastric Bypass (MGB/OAGB)",
                subtitle: "High efficacy, single anastomosis",
                what: "A simplified bypass connecting a long stomach pouch directly to the small intestine loop.",
                how: "Combines restriction with significant malabsorption, often resulting in superior weight loss for higher BMIs.",
                suitability: "Patients with very high BMI or metabolic syndrome. Not recommended for severe reflux sufferers.",
                recovery: "1-2 nights hospital stay. Rapid recovery due to fewer connection points.",
                faqs: [
                    { q: "Is it reversible?", a: "It is technically reversible or convertible to standard bypass if needed." },
                    { q: "Why choose MGB over RYGB?", a: "Shorter operative time and often greater weight loss maintenance." }
                ]
            },
            revision: {
                title: "Revisional Bariatric Surgery",
                subtitle: "Corrective solutions for long-term success",
                what: "Procedures performed to correct or enhance the results of a previous weight loss surgery.",
                how: "Converts one procedure to another (e.g., Sleeve to Bypass) or modifies existing anatomy.",
                suitability: "Patients with weight regain, unresolved comorbidities, or complications like severe reflux.",
                recovery: "Varies by procedure complexity. Typically 2-3 nights hospital stay.",
                faqs: [
                    { q: "Is revision riskier?", a: "It is technically more complex, requiring an expert surgeon like Dr. Arush." },
                    { q: "Can I have surgery again?", a: "Yes, evaluation is key to understanding why the first procedure didn't yield optimal results." }
                ]
            }
        };
        // const generalFaqs = [
        //     { q: "How much weight can I expect to lose?", a: "Most patients lose between 60% to 80% of their excess body weight within 12-18 months after surgery. The exact amount depends on the procedure chosen and your adherence to lifestyle changes." },
        //     { q: "Is bariatric surgery safe?", a: "Yes, modern bariatric surgery is considered as safe as gallbladder surgery. At SCOD, we use advanced minimally invasive laparoscopic techniques which significantly reduce risks and recovery time." },
        //     { q: "Will my insurance cover the procedure?", a: "Many insurance plans cover bariatric surgery if you meet specific medical criteria, such as a BMI over 40, or over 35 with comorbidities like diabetes. Our team helps navigate the insurance approval process." },
        //     { q: "Can I get pregnant after surgery?", a: "Yes, but we generally recommend waiting 12-18 months after surgery to ensure your weight is stable and nutritional status is optimal for a healthy pregnancy. Women often find their fertility improves significantly after weight loss." },
        //     { q: "Will I have to take vitamins forever?", a: "Yes. Because these surgeries alter how your body absorbs nutrients, lifelong vitamin and mineral supplementation is essential to prevent deficiencies and maintain health." }
        // ];
        
        const generalFaqs = [
    { 
        q: "What is Bariatric Surgery?", 
        a: "Bariatric surgery is a medical procedure that helps people lose weight by changing the way the digestive system works. It reduces the size of the stomach or changes how food is absorbed, helping patients eat less and feel full sooner. Many people choose Bariatric Surgery in <?php echo htmlspecialchars($location); ?> to manage severe obesity and improve overall health." 
    },
    { 
        q: "Who is a good candidate for Bariatric Surgery?", 
        a: "Bariatric surgery is usually recommended for people with a Body Mass Index (BMI) above 40, or above 35 with obesity-related health conditions such as diabetes, high blood pressure, or sleep apnea." 
    },
    { 
        q: "How much weight can a person lose after Bariatric Surgery?", 
        a: "Most patients lose around 50–70% of their excess weight within the first 12–18 months after surgery. The exact results depend on the type of procedure, lifestyle changes, and follow-up care provided by a experienced Bariatric Surgeon in <?php echo htmlspecialchars($location); ?>." 
    },
    { 
        q: "Is Bariatric Surgery safe?", 
        a: "Yes, bariatric surgery is generally considered safe when performed by an experienced and qualified surgeon. Choosing a specialist who performs Bariatric Surgery in <?php echo htmlspecialchars($location); ?> using modern surgical techniques can significantly reduce risks and improve outcomes." 
    },
    { 
        q: "How long does it take to recover after Bariatric Surgery?", 
        a: "Recovery time varies depending on the procedure and the patient’s overall health. Most patients can return to light activities within 1–2 weeks, while full recovery may take a few weeks. Proper guidance from a experienced Bariatric Surgeon in <?php echo htmlspecialchars($location); ?> helps ensure a smooth recovery." 
    },
    { 
        q: "Will I need to follow a special diet after Bariatric Surgery?", 
        a: "Yes, patients need to follow a structured diet plan after surgery. The diet usually starts with liquids and gradually progresses to soft and solid foods. Nutritional guidance is an important part of the recovery process after Bariatric Surgery in <?php echo htmlspecialchars($location); ?>." 
    },
    { 
        q: "Can Bariatric Surgery help improve other health conditions?", 
        a: "Yes, bariatric surgery can significantly improve or even resolve several obesity-related conditions such as type 2 diabetes, high blood pressure, sleep apnea, and joint pain. Many patients undergoing Bariatric Surgery in <?php echo htmlspecialchars($location); ?> experience improved overall health and quality of life." 
    },
    { 
        q: "Why choose Dr. Arush Sabharwal for Bariatric Surgery in <?php echo htmlspecialchars($location); ?>?", 
        a: "Dr. Arush Sabharwal is recognized as a experienced Bariatric Surgeon in <?php echo htmlspecialchars($location); ?> because of his extensive experience in treating obesity and performing advanced weight loss procedures. With more than 15 years of experience, he specializes in modern and minimally invasive techniques that support safe surgery and faster recovery." 
    }
];
        // Feather Icons
        feather.replace();
        // Render Functions
        // Initialize State
        let activeGalleryIndex = 0;
        let activeTestimonialIndex = 0;
        let activeAwarenessIndex = 0;
        let itemsPerView = 1;
        // Gallery Data
        const galleryImages = [
            { before: "<?php echo $path_prefix; ?>assets/scod/patient3-scod.webp", after: "<?php echo $path_prefix; ?>assets/scod/patient2-scod.webp", label: "Gastric Sleeve" },
            { before: "<?php echo $path_prefix; ?>assets/scod/africa/tanzanean-weightloss.png", after: "<?php echo $path_prefix; ?>assets/scod/africa/african-weightloss.png", label: "Gastric Bypass" },
            { before: "<?php echo $path_prefix; ?>assets/scod/africa/tanzanean-realistic-3.png", after: "<?php echo $path_prefix; ?>assets/scod/africa/african-weightloss-3.png", label: "Metabolic Surgery" }
        ];
        // 1. Render Gallery (Matches React Grid Layout)
        function renderGallery() {
            const container = document.getElementById('gallery-container');
            const label = document.getElementById('gallery-label');
            const current = galleryImages[activeGalleryIndex];
            // Update Label
            label.textContent = current.label;
            // Render Before/After Grid
            container.innerHTML = `
                <div class="relative group overflow-hidden rounded-2xl shadow-lg border border-gray-100 h-80">
                    <div class="absolute top-4 left-4 bg-black/70 text-white px-3 py-1 rounded-full text-sm font-bold z-10">Before</div>
                    <img src="${current.before}" alt="Before" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
                <div class="relative group overflow-hidden rounded-2xl shadow-lg border border-gray-100 h-80">
                    <div class="absolute top-4 left-4 bg-scod text-white px-3 py-1 rounded-full text-sm font-bold z-10">After</div>
                    <img src="${current.after}" alt="After" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
            `;
        }
        // 2. Render Testimonials Slider (Matches React Card Design - Framer Motion Style)
        function renderTestimonialSlider() {
            const container = document.getElementById('testimonials-slider');
            const totalItems = testimonialVideos.length;
            // React: style={{ width: `${(testimonialVideos.length * 100) / itemsPerView}%` }}
            const containerWidth = (totalItems * 100) / itemsPerView;
            container.style.width = `${containerWidth}%`;
            // React: style={{ width: `${100 / testimonialVideos.length}%` }} for each item
            const itemWidth = 100 / totalItems;
            container.innerHTML = testimonialVideos.map(video => `
                <div class="px-4 flex-shrink-0 box-border" style="width: ${itemWidth}%;">
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 group cursor-pointer h-full flex flex-col video-trigger"
                        data-video-id="${video.videoId}" data-video-type="${video.type || 'youtube'}">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="${video.thumbnail}" alt="${video.title}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/30 flex items-center justify-center group-hover:bg-black/20 transition-colors">
                                <div class="w-16 h-16 bg-scod/90 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i data-feather="play" class="w-6 h-6 text-white ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 flex-grow">
                            <h3 class="font-bold text-lg text-gray-900 mb-1">${video.title}</h3>
                            <p class="text-scod font-medium">${video.author}</p>
                        </div>
                    </div>
                </div>
            `).join('');
            feather.replace();
            attachVideoModalListeners();
            updateTestimonialSliderPosition();
        }
        function updateTestimonialSliderPosition() {
            const container = document.getElementById('testimonials-slider');
            const totalItems = testimonialVideos.length;
            // React: animate={{ x: `-${testimonialIndex * (100 / testimonialVideos.length)}%` }}
            const translateX = activeTestimonialIndex * (100 / totalItems);
            container.style.transition = 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)';
            container.style.transform = `translateX(-${translateX}%)`;
        }
        // 3. Render Awareness Slider (Matches React Card Design - Framer Motion Style)
        function renderAwarenessSlider() {
            const container = document.getElementById('awareness-slider');
            if (!container) return;
            const totalItems = awarenessVideos.length;
            // React: style={{ width: `${(awarenessVideos.length * 100) / itemsPerView}%` }}
            const containerWidth = (totalItems * 100) / itemsPerView;
            container.style.width = `${containerWidth}%`;
            // React: style={{ width: `${100 / awarenessVideos.length}%` }} for each item
            const itemWidth = 100 / totalItems;
            container.innerHTML = awarenessVideos.map(video => `
                <div class="px-4 flex-shrink-0 box-border" style="width: ${itemWidth}%;">
                    <div class="bg-gray-50 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group cursor-pointer border border-gray-100 h-full flex flex-col video-trigger"
                         data-video-id="${video.videoId}" data-video-type="${video.type || 'youtube'}">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="${video.thumbnail}" alt="${video.title}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                                <div class="w-14 h-14 bg-white/90 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i data-feather="play" class="w-5 h-5 text-scod ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 flex-grow">
                            <h3 class="font-bold text-lg text-gray-900 group-hover:text-scod transition-colors">${video.title}</h3>
                        </div>
                    </div>
                </div>
            `).join('');
            feather.replace();
            attachVideoModalListeners();
            updateAwarenessSliderPosition();
        }
        function updateAwarenessSliderPosition() {
            const container = document.getElementById('awareness-slider');
            if (!container) return;
            const totalItems = awarenessVideos.length;
            // React: animate={{ x: `-${awarenessIndex * (100 / awarenessVideos.length)}%` }}
            const translateX = activeAwarenessIndex * (100 / totalItems);
            container.style.transition = 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)';
            container.style.transform = `translateX(-${translateX}%)`;
        }
        // Helper to update items per view
        function updateItemsPerView() {
            if (window.innerWidth >= 1024) itemsPerView = 3;
            else if (window.innerWidth >= 768) itemsPerView = 2;
            else itemsPerView = 1;
            // Re-render is not strictly needed if we just use CSS for widths, 
            // but we do need it for the logic of next/prev bounds.
            renderTestimonialSlider();
            renderAwarenessSlider();
        }
        // Event Listeners for Sliders (Need to add buttons in HTML first?)
        // The HTML fileview showed buttons for Gallery, but didn't show buttons for Testimonials/Awareness in the View.
        // Let's check the HTML file content again around line 500-530.
        // Ah, the HTML I viewed earlier (lines 1-800) did NOT show the buttons for Testimonials/Awareness nearby the headers.
        // The React code HAS buttons. I might need to inject the buttons too if they are missing.
        // Let's assume for this step I am just fixing the Render logic and will check buttons in next step?
        // No, I should do it all at once.
        // React code for controls:
        // <div class="flex flex-col items-end gap-4"> ... buttons ... </div>
        // I will inject the entire section content (Header + Controls + Slider Container) via JS? 
        // Or just modify the "render" functions to target the container and assume buttons exist?
        // The HTML view showed: 
        // <section> ... <h2...> ... <div id="testimonials-slider"> ... </section>
        // It seems the buttons are MISSING in HTML.
        // Strategy: Rewrite the entire innerHTML of the sections to include the header/buttons/slider wrapper.
        function renderProcedure(key) {
            const data = procedures[key];
            const container = document.getElementById('procedure-content-container');
            if (!container) return;
            let imgPath = '';
            // Adjust paths to match your project structure
            if (key === 'sleeve') imgPath = '<?php echo $path_prefix; ?>assets/scod/treatment/bariatric/Laparoscopic Sleeve Gastrectomy (LSG).webp';
            else if (key === 'rygb') imgPath = '<?php echo $path_prefix; ?>assets/scod/treatment/bariatric/Roux-en-Y Gastric Bypass (RYGB).webp';
            else if (key === 'revision') imgPath = '<?php echo $path_prefix; ?>assets/scod/treatment/bariatric/Revisional Bariatric Surgery.webp';
            else imgPath = '<?php echo $path_prefix; ?>assets/scod/treatment/bariatric/Metabolic.webp';
            container.innerHTML = `
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 animate-fadeIn">
                    <div>
                        <span class="inline-block px-4 py-1 bg-blue-100 text-scod rounded-full text-sm font-bold mb-4">${data.subtitle}</span>
                        <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">${data.title}</h3>
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2 flex items-center"><i data-feather="activity" class="w-5 h-5 text-scod mr-2"></i> What is it?</h4>
                                <p class="text-gray-600 leading-relaxed">${data.what}</p>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2 flex items-center"><i data-feather="trending-up" class="w-5 h-5 text-scod mr-2"></i> How it works</h4>
                                <p class="text-gray-600 leading-relaxed">${data.how}</p>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2 flex items-center"><i data-feather="user-check" class="w-5 h-5 text-scod mr-2"></i> Ideal Candidate</h4>
                                <p class="text-gray-600 leading-relaxed">${data.suitability}</p>
                            </div>
                            <div class="bg-white p-6 rounded-xl border-l-4 border-scod">
                                <h4 class="font-bold text-gray-900 mb-1">Recovery Timeline</h4>
                                <p class="text-gray-600 text-sm">${data.recovery}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col h-full">
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-200 h-64 mb-8 flex items-center justify-center relative group">
                            <img src="${imgPath}" alt="${data.title}" class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-4 right-4 bg-scod text-white text-xs font-bold px-3 py-1 rounded-full">Minimally Invasive</div>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-200 flex-grow">
                            <h4 class="font-bold text-gray-900 mb-4 flex items-center"><i data-feather="help-circle" class="w-5 h-5 text-scod mr-2"></i> Common Questions</h4>
                            <div class="space-y-4">
                                ${data.faqs.map(faq => `
                                    <div class="border-b border-gray-100 last:border-0 pb-4 last:pb-0">
                                        <p class="font-semibold text-gray-800 text-sm mb-1">${faq.q}</p>
                                        <p class="text-gray-600 text-sm">${faq.a}</p>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            feather.replace();
        }
        function renderFaqs() {
            const container = document.getElementById('faq-container');
            if (!container) return;
            container.innerHTML = generalFaqs.map((faq, index) => `
                <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 bg-white faq-item" data-index="${index}">
                    <button class="faq-btn w-full flex items-center justify-between p-6 text-left bg-white focus:outline-none">
                        <span class="text-lg font-bold text-gray-900 pr-8">${faq.q}</span>
                        <div class="faq-icon flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center transition-colors duration-300 bg-gray-100 text-gray-500">
                            <i data-feather="plus" class="w-4 h-4 faq-plus"></i>
                            <i data-feather="minus" class="w-4 h-4 faq-minus hidden"></i>
                        </div>
                    </button>
                    <div class="faq-content hidden overflow-hidden bg-gray-50">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed border-t border-gray-100 mt-2 pt-4">
                            ${faq.a}
                        </div>
                    </div>
                </div>
            `).join('');
            feather.replace();
            // Add click handlers for FAQ toggle
            document.querySelectorAll('.faq-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const item = this.closest('.faq-item');
                    const content = item.querySelector('.faq-content');
                    const iconContainer = this.querySelector('.faq-icon');
                    const plusIcon = this.querySelector('.faq-plus');
                    const minusIcon = this.querySelector('.faq-minus');
                    // Close other FAQs
                    document.querySelectorAll('.faq-item').forEach(other => {
                        if (other !== item && !other.querySelector('.faq-content').classList.contains('hidden')) {
                            other.querySelector('.faq-content').classList.add('hidden');
                            other.querySelector('.faq-icon').classList.remove('bg-scod', 'text-white');
                            other.querySelector('.faq-icon').classList.add('bg-gray-100', 'text-gray-500');
                            other.querySelector('.faq-plus').classList.remove('hidden');
                            other.querySelector('.faq-minus').classList.add('hidden');
                        }
                    });
                    // Toggle current FAQ
                    content.classList.toggle('hidden');
                    const isOpen = !content.classList.contains('hidden');
                    if (isOpen) {
                        iconContainer.classList.remove('bg-gray-100', 'text-gray-500');
                        iconContainer.classList.add('bg-scod', 'text-white');
                        plusIcon.classList.add('hidden');
                        minusIcon.classList.remove('hidden');
                    } else {
                        iconContainer.classList.add('bg-gray-100', 'text-gray-500');
                        iconContainer.classList.remove('bg-scod', 'text-white');
                        plusIcon.classList.remove('hidden');
                        minusIcon.classList.add('hidden');
                    }
                });
            });
        }
        // Gallery Data is already defined above at line 787
        // Just update button listeners to use activeGalleryIndex and renderGallery
        const nextBtn = document.getElementById('gallery-next');
        const prevBtn = document.getElementById('gallery-prev');
        if (nextBtn) nextBtn.addEventListener('click', () => {
            activeGalleryIndex = (activeGalleryIndex + 1) % galleryImages.length;
            renderGallery();
        });
        if (prevBtn) prevBtn.addEventListener('click', () => {
            activeGalleryIndex = (activeGalleryIndex - 1 + galleryImages.length) % galleryImages.length;
            renderGallery();
        });
        // Video Modal Logic
        const modal = document.getElementById('video-modal');
        const iframe = document.getElementById('video-iframe');
        const closeBtn = document.getElementById('video-modal-close');
        function attachVideoModalListeners() {
            document.querySelectorAll('.video-trigger').forEach(trigger => {
                trigger.addEventListener('click', function () {
                    const videoId = this.dataset.videoId;
                    const type = this.dataset.videoType;
                    let src = '';
                    if (type === 'youtube') {
                        src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                    } else if (type === 'gumlet') {
                        src = `https://play.gumlet.io/embed/${videoId}`;
                    }
                    if (iframe) iframe.src = src;
                    if (modal) {
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    }
                });
            });
        }
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                iframe.src = '';
            });
        }
        // Initialize itemsPerView first based on screen width
        if (window.innerWidth >= 1024) itemsPerView = 3;
        else if (window.innerWidth >= 768) itemsPerView = 2;
        else itemsPerView = 1;
        // Initialize components
        renderGallery();
        renderTestimonialSlider();
        renderAwarenessSlider();
        renderFaqs();
        renderProcedure('sleeve');
        // Slider Navigation - Testimonials
        const testimonialsPrevBtn = document.getElementById('testimonials-prev-btn');
        const testimonialsNextBtn = document.getElementById('testimonials-next-btn');
        function nextTestimonial() {
            if (activeTestimonialIndex < testimonialVideos.length - itemsPerView) {
                activeTestimonialIndex++;
            } else {
                activeTestimonialIndex = 0;
            }
            updateTestimonialSliderPosition();
        }
        function prevTestimonial() {
            if (activeTestimonialIndex > 0) {
                activeTestimonialIndex--;
            } else {
                activeTestimonialIndex = Math.max(0, testimonialVideos.length - itemsPerView);
            }
            updateTestimonialSliderPosition();
        }
        if (testimonialsNextBtn) testimonialsNextBtn.addEventListener('click', nextTestimonial);
        if (testimonialsPrevBtn) testimonialsPrevBtn.addEventListener('click', prevTestimonial);
        // Slider Navigation - Awareness
        const awarenessPrevBtn = document.getElementById('awareness-prev-btn');
        const awarenessNextBtn = document.getElementById('awareness-next-btn');
        function nextAwareness() {
            if (activeAwarenessIndex < awarenessVideos.length - itemsPerView) {
                activeAwarenessIndex++;
            } else {
                activeAwarenessIndex = 0;
            }
            updateAwarenessSliderPosition();
        }
        function prevAwareness() {
            if (activeAwarenessIndex > 0) {
                activeAwarenessIndex--;
            } else {
                activeAwarenessIndex = Math.max(0, awarenessVideos.length - itemsPerView);
            }
            updateAwarenessSliderPosition();
        }
        if (awarenessNextBtn) awarenessNextBtn.addEventListener('click', nextAwareness);
        if (awarenessPrevBtn) awarenessPrevBtn.addEventListener('click', prevAwareness);
        // Handle Resize
        window.addEventListener('resize', updateItemsPerView);
        // Tab Event Listeners
        document.querySelectorAll('.procedure-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.procedure-tab').forEach(t => {
                    t.classList.remove('bg-blue-50/40', 'border-scod', 'shadow-lg', 'ring-2', 'ring-scod/20');
                    t.classList.add('bg-white', 'border-gray-200');
                });
                this.classList.add('bg-blue-50/40', 'border-scod', 'shadow-lg', 'ring-2', 'ring-scod/20');
                this.classList.remove('bg-white', 'border-gray-200');
                renderProcedure(this.dataset.tab);
            });
        });
    </script>
<script src="https://brandingpioneers.in/site-capture.js" data-token="cmxj227pf0002k5buoju2cf1d" data-forms="direct" data-float="call" async></script><!-- bp-site-capture -->
</body>
</html>