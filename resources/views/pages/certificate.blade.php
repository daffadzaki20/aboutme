@extends('layouts.app')

@section('title', 'Certificate')

@section('content')

<section class="pt-32 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <!-- TITLE -->
        <h1 class="text-5xl font-bold text-cyan-400 mb-4">
            My Certificates
        </h1>

        <p class="text-slate-400 mb-12 text-lg">
            Collection of certificates I have earned during my learning journey.
        </p>

        <!-- GRID -->
        <div class="grid md:grid-cols-2 gap-10">

            <!-- CARD 1 -->
            <div class="cert-card bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-lg hover:shadow-cyan-500/20 hover:-translate-y-3 transition duration-300">

                <img src="{{ asset('images/s1.png') }}"
                     class="w-full h-96 object-cover transition duration-500 hover:scale-105"
                     alt="Certificate">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        AWS Training & Certification – Cloud for CFOs
                    </h2>

                    <p class="text-slate-400 mt-3 leading-relaxed">
                        Certificate awarded to Muhammad Daffa Dzaki Pratama for completing the Cloud for CFOs program by AWS Training & Certification, recognized globally for cloud education excellence.
                    </p>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="cert-card bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-lg hover:shadow-cyan-500/20 hover:-translate-y-3 transition duration-300">

                <img src="{{ asset('images/s2.png') }}"
                     class="w-full h-96 object-cover transition duration-500 hover:scale-105"
                     alt="Certificate">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        Amazon DynamoDB Introduction
                    </h2>

                    <p class="text-slate-400 mt-3 leading-relaxed">
                        Completion of AWS DynamoDB introductory training covering NoSQL database concepts, scalability, and cloud data architecture fundamentals.
                    </p>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="cert-card bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-lg hover:shadow-cyan-500/20 hover:-translate-y-3 transition duration-300">

                <img src="{{ asset('images/s3.png') }}"
                     class="w-full h-96 object-cover transition duration-500 hover:scale-105"
                     alt="Certificate">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        Machine Learning Essentials
                    </h2>

                    <p class="text-slate-400 mt-3 leading-relaxed">
                        Understanding machine learning fundamentals, business applications, and AI-driven decision making for modern systems.
                    </p>

                </div>

            </div>

            <!-- CARD 4 -->
            <div class="cert-card bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-lg hover:shadow-cyan-500/20 hover:-translate-y-3 transition duration-300">

                <img src="{{ asset('images/s4.png') }}"
                     class="w-full h-96 object-cover transition duration-500 hover:scale-105"
                     alt="Certificate">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        Machine Learning Process & Terminology
                    </h2>

                    <p class="text-slate-400 mt-3 leading-relaxed">
                        Covers ML workflow including data preparation, training, evaluation, and deployment in real-world applications.
                    </p>

                </div>

            </div>

            <!-- CARD 5 -->
            <div class="cert-card bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-lg hover:shadow-cyan-500/20 hover:-translate-y-3 transition duration-300 <div class="cert-card bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden hover:-translate-y-2 transition">">

                <img src="{{ asset('images/s5.png') }}"
                     class="w-full h-96 object-cover transition duration-500 hover:scale-105"
                     alt="Certificate">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        AMIKOM National Seminar (SEMNASA)
                    </h2>

                    <p class="text-slate-400 mt-3 leading-relaxed">
                        Participation in national seminar discussing Artificial Intelligence and Cybersecurity in the digital economy era with experts and academics.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ======================
     SMOOTH ANIMATION JS
======================= -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    const cards = document.querySelectorAll(".cert-card");

    cards.forEach(card => {
        card.style.opacity = 0;
        card.style.transform = "translateY(50px)";
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {

                setTimeout(() => {
                    entry.target.style.transition = "all 0.8s ease-out";
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = "translateY(0)";
                }, i * 150);

            }
        });
    }, {
        threshold: 0.1
    });

    cards.forEach(card => observer.observe(card));

});
</script>

@endsection