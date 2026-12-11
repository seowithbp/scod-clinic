<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surgical Services | SCOD Clinic Bariatric & Metabolic Care</title>
    <meta name="description"
        content="Explore SCOD Clinic's comprehensive range of surgical services. From bariatric and metabolic surgery to advanced laparoscopic procedures, we provide holistic, evidence-based care.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { scod: '#1876AA' }, fontFamily: { sans: ['"Nunito Sans"', 'sans-serif'] } } } }</script>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="../css/custom.css">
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
    </style>
</head>
<body class="min-h-screen bg-white text-gray-900 pt-20">
    <!-- NAVBAR -->
    <?php $path_prefix = '../'; include '../includes/header.php'; ?>
    <!-- Hero Section -->
    <section class="relative h-[500px] flex items-center bg-gray-900 text-white overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="/assets/scod/scod-breadcrumbs/Surgical Solutions.webp"
                alt="Surgical Solutions" class="w-full h-full object-cover object-center" />
            <div class="absolute inset-0 bg-gradient-to-r from-scod/95 via-scod/80 to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-3xl observe-animate" data-animation="fade-in-up">
                <div
                    class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full mb-6 border border-white/20">
                    <i data-feather="activity" class="w-5 h-5 text-emerald-300"></i>
                    <span class="text-sm font-bold tracking-wide uppercase">Clinical Excellence</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight text-white">
                    Surgical Solutions for <br /> <span class="text-emerald-300">Better Health</span>
                </h1>
                <p class="text-lg md:text-xl text-blue-100 mb-8 leading-relaxed font-light max-w-2xl">
                    When needed, evidence-based surgical interventions offer a path to long-term health and renewed
                    vitality.
                </p>
            </div>
        </div>
    </section>
    <!-- Who Needs Surgery? -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 observe-animate" data-animation="fade-in-right">
                    <img src="../assets/scod/expertise/doctor-consultation.png" alt="Doctor Consultation"
                        class="rounded-2xl shadow-lg w-full h-[500px] object-cover">
                </div>
                <div class="lg:col-span-7 observe-animate" data-animation="fade-in-left">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        Who is a Candidate for <span class="text-scod">Surgery?</span>
                    </h2>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Surgery is a major medical decision. It is recommended when other methods haven't provided the
                        necessary results or when specific medical conditions require intervention.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div
                            class="bg-gray-50 p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                            <h4 class="font-bold text-xl text-gray-900 mb-3 flex items-center">
                                <i data-feather="alert-circle" class="text-scod mr-2"></i>
                                Weight Related
                            </h4>
                            <ul class="space-y-2 text-gray-600 text-sm">
                                <li>• BMI Criteria met</li>
                                <li>• Obesity-related health issues</li>
                                <li>• Previous unsuccessful treatments</li>
                            </ul>
                        </div>
                        <div
                            class="bg-gray-50 p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                            <h4 class="font-bold text-xl text-gray-900 mb-3 flex items-center">
                                <i data-feather="heart" class="text-scod mr-2"></i>
                                General Surgery
                            </h4>
                            <ul class="space-y-2 text-gray-600 text-sm">
                                <li>• Symptomatic Gallstones</li>
                                <li>• Hernias (Inguinal/Ventral)</li>
                                <li>• Appendicitis</li>
                                <li>• Severe Acid Reflux</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- SCOD Safety Standard -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900">The SCOD <span class="text-scod">Safety Standard</span>
                </h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Your safety is our absolute priority. We combine surgical expertise with world-class infrastructure
                    to ensure the highest standards of care.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card 1 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-scod/30 hover:shadow-lg transition-all duration-300 observe-animate"
                    data-animation="fade-in-up">
                    <div
                        class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-scod shadow-sm mb-4">
                        <i data-feather="users" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-3">Expert Multidisciplinary Team</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Your care is managed not just by a surgeon, but by
                        a team including anesthesiologists, cardiologists, and specialists.</p>
                </div>
                <!-- Card 2 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-scod/30 hover:shadow-lg transition-all duration-300 observe-animate delay-100"
                    data-animation="fade-in-up">
                    <div
                        class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-scod shadow-sm mb-4">
                        <i data-feather="activity" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-3">Advanced Technology</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">We utilize 4K/3D laparoscopic systems and the
                        latest energy devices to ensure precision, minimal blood loss, and faster healing.</p>
                </div>
                <!-- Card 3 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-scod/30 hover:shadow-lg transition-all duration-300 observe-animate delay-200"
                    data-animation="fade-in-up">
                    <div
                        class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-scod shadow-sm mb-4">
                        <i data-feather="shield" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-3">Strict Safety Protocols</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Adherence to international ERAS (Enhanced Recovery
                        After Surgery) protocols to minimize pain and hospital stay.</p>
                </div>
                <!-- Card 4 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-scod/30 hover:shadow-lg transition-all duration-300 observe-animate delay-300"
                    data-animation="fade-in-up">
                    <div
                        class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-scod shadow-sm mb-4">
                        <i data-feather="check-circle" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-3">Hospital Infrastructure</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Operated in high-volume, accredited centers with
                        dedicated surgical setups and ICU backup for absolute safety.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Surgical Expertise -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900">Our Surgical <span class="text-scod">Expertise</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Bariatric Surgery -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col overflow-hidden group h-full observe-animate"
                    data-animation="fade-in-up">
                    <div class="h-56 overflow-hidden relative">
                        <img src="../assets/scod/treatment/bariatric/Laparoscopic Sleeve Gastrectomy (LSG).webp"
                            alt="Bariatric Surgery"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-80 group-hover:opacity-60 transition-opacity">
                        </div>
                        <h3 class="absolute bottom-4 left-6 text-2xl font-bold text-white drop-shadow-md">Bariatric
                            Surgery</h3>
                    </div>
                    <div class="p-8 flex flex-col flex-grow justify-between">
                        <p class="text-gray-600 mb-6 leading-relaxed flex-grow">Procedures like Sleeve Gastrectomy and
                            Gastric Bypass to restrict food intake and reduce hunger.</p>
                        <a href="bariatric-surgery.php"
                            class="inline-flex items-center font-bold text-blue-700 hover:text-blue-800 hover:underline mt-auto">
                            Learn More <i data-feather="arrow-right" class="ml-2 w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <!-- Laparoscopic Surgery -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col overflow-hidden group h-full observe-animate delay-100"
                    data-animation="fade-in-up">
                    <div class="h-56 overflow-hidden relative">
                        <img src="../assets/scod/Laparoscopic Surgery.webp" alt="Laparoscopic Surgery"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-80 group-hover:opacity-60 transition-opacity">
                        </div>
                        <h3 class="absolute bottom-4 left-6 text-2xl font-bold text-white drop-shadow-md">Laparoscopic
                            Surgery</h3>
                    </div>
                    <div class="p-8 flex flex-col flex-grow justify-between">
                        <p class="text-gray-600 mb-6 leading-relaxed flex-grow">Minimally invasive solutions for
                            gallstones, hernias, and other abdominal conditions.</p>
                        <a href="laparoscopic-surgery.php"
                            class="inline-flex items-center font-bold text-indigo-700 hover:text-indigo-800 hover:underline mt-auto">
                            Learn More <i data-feather="arrow-right" class="ml-2 w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <!-- Body Contouring -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col overflow-hidden group h-full observe-animate delay-200"
                    data-animation="fade-in-up">
                    <div class="h-56 overflow-hidden relative">
                        <img src="../assets/scod/Body Contouring.webp" alt="Body Contouring"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-80 group-hover:opacity-60 transition-opacity">
                        </div>
                        <h3 class="absolute bottom-4 left-6 text-2xl font-bold text-white drop-shadow-md">Body
                            Contouring</h3>
                    </div>
                    <div class="p-8 flex flex-col flex-grow justify-between">
                        <p class="text-gray-600 mb-6 leading-relaxed flex-grow">Reconstructive procedures to remove
                            excess skin and restore body shape after weight loss.</p>
                        <a href="body-contouring.php"
                            class="inline-flex items-center font-bold text-purple-700 hover:text-purple-800 hover:underline mt-auto">
                            Learn More <i data-feather="arrow-right" class="ml-2 w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Patient Pathway -->
    <section class="py-16 bg-gray-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900">Your Journey <span class="text-scod">to Health</span></h2>
                <p class="text-gray-600 mt-4">A structured pathway designed for your comfort and success.</p>
            </div>
            <div class="relative">
                <!-- Connecting Line (Desktop) -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gray-200 -translate-y-1/2 z-0"></div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    <!-- Step 1 -->
                    <div class="bg-white p-6 rounded-2xl text-center border border-gray-100 shadow-lg md:shadow-md hover:shadow-xl transition-all duration-300 observe-animate"
                        data-animation="fade-in-up">
                        <div
                            class="w-16 h-16 bg-scod text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-lg border-4 border-white">
                            <i data-feather="user-check" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Consultation</h3>
                        <p class="text-gray-500 text-sm">Initial meeting with Dr. Arush to discuss goals and history.
                        </p>
                    </div>
                    <!-- Step 2 -->
                    <div class="bg-white p-6 rounded-2xl text-center border border-gray-100 shadow-lg md:shadow-md hover:shadow-xl transition-all duration-300 observe-animate delay-100"
                        data-animation="fade-in-up">
                        <div
                            class="w-16 h-16 bg-scod text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-lg border-4 border-white">
                            <i data-feather="clipboard" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Evaluation</h3>
                        <p class="text-gray-500 text-sm">Comprehensive health check, blood work, and fitness clearance.
                        </p>
                    </div>
                    <!-- Step 3 -->
                    <div class="bg-white p-6 rounded-2xl text-center border border-gray-100 shadow-lg md:shadow-md hover:shadow-xl transition-all duration-300 observe-animate delay-200"
                        data-animation="fade-in-up">
                        <div
                            class="w-16 h-16 bg-scod text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-lg border-4 border-white">
                            <i data-feather="activity" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Surgery</h3>
                        <p class="text-gray-500 text-sm">Minimally invasive procedure with typically 1-2 days hospital
                            stay.</p>
                    </div>
                    <!-- Step 4 -->
                    <div class="bg-white p-6 rounded-2xl text-center border border-gray-100 shadow-lg md:shadow-md hover:shadow-xl transition-all duration-300 observe-animate delay-300"
                        data-animation="fade-in-up">
                        <div
                            class="w-16 h-16 bg-scod text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-lg border-4 border-white">
                            <i data-feather="trending-up" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Follow-up</h3>
                        <p class="text-gray-500 text-sm">Lifetime support for health monitoring and success.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA -->
    <section class="py-16 bg-gradient-to-r from-scod to-blue-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-8">Ready to Take the Next Step?</h2>
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="bariatric-surgery.php"
                    class="bg-white text-scod px-8 py-4 rounded-full font-bold text-lg hover:bg-gray-100 transition-all shadow-lg flex items-center justify-center space-x-2">
                    <i data-feather="activity" class="w-5 h-5"></i>
                    <span>View Bariatric Surgery</span>
                </a>
                <a href="../contact.php"
                    class="bg-transparent border-2 border-white/30 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white/10 transition-all flex items-center justify-center space-x-2">
                    <i data-feather="clipboard" class="w-5 h-5"></i>
                    <span>Book Appointment</span>
                </a>
            </div>
        </div>
    </section>
    <!-- FOOTER -->
    <?php include '../includes/footer.php'; ?>
    <script>
        feather.replace();
        // Simple Intersection Observer for scroll animations
        document.addEventListener("DOMContentLoaded", function () {
            const observerOptions = { root: null, rootMargin: '0px', threshold: 0.1 };
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            document.querySelectorAll('.observe-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
<script src="https://brandingpioneers.in/site-capture.js" data-token="cmxj227pf0002k5buoju2cf1d" data-forms="direct" data-float="call" async></script><!-- bp-site-capture -->
</body>
</html>