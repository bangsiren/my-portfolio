<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('portfolio-theme');
                if (theme === 'light' || theme === 'dark') {
                    document.documentElement.setAttribute('data-theme', theme);
                }
            } catch (e) {}
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $seoTitle = __('meta.title');
        $seoDescription = __('meta.description');
        $seoUrl = rtrim(config('app.url'), '/');
        $seoImage = asset('images/my_logo.png');
        $ogLocales = ['en' => 'en_US', 'fr' => 'fr_FR', 'de' => 'de_DE'];
        $ogLocale = $ogLocales[app()->getLocale()] ?? 'en_US';
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $seoUrl }}/">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $seoUrl }}/">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:locale" content="{{ $ogLocale }}">
    <meta property="og:site_name" content="{{ __('meta.site_name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "WebSite",
                "@id": "{{ $seoUrl }}/#website",
                "url": "{{ $seoUrl }}/",
                "name": @json(__('meta.site_name')),
                "description": @json($seoDescription),
                "publisher": { "@id": "{{ $seoUrl }}/#person" },
                "inLanguage": @json(app()->getLocale())
            },
            {
                "@type": "Person",
                "@id": "{{ $seoUrl }}/#person",
                "name": "Bangsi Rene Tang",
                "jobTitle": @json(__('meta.job_title')),
                "url": "{{ $seoUrl }}/",
                "email": "bangsir61@gmail.com",
                "image": "{{ $seoImage }}",
                "sameAs": [
                    "https://github.com/bangsiren",
                    "https://www.linkedin.com/in/bangsi-rene-3b267b232/"
                ],
                "knowsAbout": [
                    "React",
                    "Laravel",
                    "TypeScript",
                    "Node.js",
                    "Vue.js",
                    "Full-Stack Development"
                ]
            }
        ]
    }
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/my_logo.png') }}">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    <div>
        <header data-text="text">
            <div class="header-start">
              <a href="#" class="header-logo-link">
                <img class="header-logo header-logo--dark" src="{{ asset('images/my_logo.png') }}" alt="Bangsi Rene Tang">
                <img class="header-logo header-logo--light" src="{{ asset('images/my-logo_ligh.png') }}" alt="Bangsi Rene Tang">
              </a>
              <span class="availability-badge" role="status">
                <span class="availability-dot" aria-hidden="true"></span>
                {{ __('availability.badge') }}
              </span>
            </div>
            
            <div class="nav-links">
                <ul><li><a href="#about">{{ __('nav.about') }}</a></li></ul>
                <ul><li><a href="#work">{{ __('nav.work') }}</a></li></ul>
                <ul><li><a href="#expertise">{{ __('nav.expertise') }}</a></li></ul>
                <ul><li><a href="#contact">{{ __('nav.contact') }}</a></li></ul>
            </div>
            <div class="header-actions">
                @include('partials.theme-toggle')
                @include('partials.lang-switcher')
            </div>
            <button class="hamburger-btn" id="hamburger-btn" type="button" aria-label="{{ __('nav.toggle_menu') }}" aria-expanded="false" aria-controls="mobile-nav">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </header>
        <nav class="mobile-nav" id="mobile-nav" aria-label="{{ __('nav.mobile') }}">
            <div class="mobile-nav-particles" id="mobile-nav-particles" aria-hidden="true"></div>
            <span class="availability-badge availability-badge--mobile" role="status">
                <span class="availability-dot" aria-hidden="true"></span>
                {{ __('availability.badge') }}
            </span>
            <a href="#about">{{ __('nav.about') }}</a>
            <a href="#work">{{ __('nav.work') }}</a>
            <a href="#expertise">{{ __('nav.expertise') }}</a>
            <a href="#contact">{{ __('nav.contact') }}</a>
            <div class="mobile-nav-tools">
                @include('partials.theme-toggle', ['class' => 'theme-toggle--mobile'])
                @include('partials.lang-switcher', ['class' => 'lang-switcher--mobile'])
            </div>
        </nav>
        <div class="i-do-things-box">
            <h2 class="things-i-do">
                @foreach (mb_str_split(__('hero.title')) as $letter)
                    <span data-letter="{{ $letter }}">{{ $letter }}</span>
                @endforeach
            </h2>
            <p class="hero-tagline">{{ __('hero.tagline') }}</p>
            <p class="hero-value-prop">{{ __('hero.value_prop') }}</p>
            <div class="hero-cta">
                <a href="#work" class="hero-cta-btn hero-cta-btn-primary">{{ __('hero.cta.work') }}</a>
                <a
                    href="{{ route('cv.download') }}"
                    class="hero-cta-btn hero-cta-btn-secondary"
                    id="cv-download-btn"
                    data-view-url="{{ route('cv.show') }}"
                >{{ __('hero.cta.cv') }}</a>
            </div>
        </div>
        <div class="me-content">
            <p class="short-about-me">
                <small class="emoji">☻</small>
                <strong class="hello">
                    @foreach (mb_str_split(__('hero.hello')) as $letter)
                        <span>{{ $letter }}</span>
                    @endforeach
                </strong>
                {{ __('hero.intro') }}
            </p>
        </div>
    <section id="about" class="about-me-section">
        <div>
            <div class="about-title-div">
                <h2 class="about-me-title ok">{{ __('about.title') }}</h2>
            </div>
            <p class="about-me-sub-title">{{ __('about.subtitle') }}</p>
        </div>
        <div class="about-bottom-box">
           <div class="about-left-box">
            <div class="about-profile-row">
                <figure class="about-headshot">
                    <div class="about-headshot-frame">
                        <div class="about-headshot-frame__track" aria-hidden="true"></div>
                        <div class="about-headshot-frame__inner">
                            <img src="{{ asset('images/Bangsi.jpeg') }}" alt="{{ __('about.headshot_alt') }}" width="280" height="350" loading="lazy">
                        </div>
                    </div>
                    <figcaption class="about-headshot-caption">
                        <span class="about-headshot-name">Bangsi Rene Tang</span>
                        <span class="about-headshot-role">{{ __('about.role') }}</span>
                    </figcaption>
                </figure>
                <div class="about-left-content">
            <h3 class="get-to-know-me">{{ __('about.get_to_know') }}</h3>
            <p class="know-me-info">
                {{ __('about.p1') }}
                <br><br>
                {{ __('about.p2') }}
                <br><br>
                {{ __('about.p3') }}
                <br><br>
                {{ __('about.p4') }}
                <br><br>
                {{ __('about.p5') }}
            </p>
                </div>
            </div>
           </div>
           <div class="about-right-box">
            <h3 class="education-title">{{ __('about.education_title') }}</h3>
              <div class="edu-box">
                 <div class="edu-and-exp">
                    <p class="date">2026 – {{ __('about.exp.present') }}</p>
                    <p class="course">{{ __('about.exp.senior_fullstack') }}</p>
                    <p class="school">Liongate</p>
                 </div>
                 <div class="edu-and-exp">
                    <p class="date">May 2025 – {{ __('about.exp.present') }}</p>
                    <p class="course">{{ __('about.exp.fullstack') }}</p>
                    <p class="school">Fynanc • {{ __('about.exp.remote') }}</p>
                 </div>
                 <div class="edu-and-exp">
                    <p class="date">Nov 2024 – {{ __('about.exp.present') }}</p>
                    <p class="course">{{ __('about.exp.senior_fe') }}</p>
                    <p class="school">LivQuiz • {{ __('about.exp.remote') }}</p>
                 </div>
                 <div class="edu-and-exp">
                    <p class="date">2021 – 2022</p>
                    <p class="course">{{ __('about.exp.frontend') }}</p>
                    <p class="school">Vertigo Cameroon / Seven Advanced Academy</p>
                 </div>
                 <div class="edu-and-exp">
                    <p class="date">2019 – 2021</p>
                    <p class="course">{{ __('about.exp.certificate') }}</p>
                    <p class="school">Seven Advanced Academy • Douala, Cameroon</p>
                 </div>
                 <div class="edu-and-exp">
                    <p class="date">B.Tech & HND</p>
                    <p class="course">{{ __('about.exp.software_eng') }}</p>
                    <p class="school">IUGET / University Institute Gulf of Guinea</p>
                 </div>
              </div>
           </div>
        </div>
    </section>
    <section id="work">
        <div class="projects-wrap">
            <div class="projects-header-box">
                <h2 class="project">{{ __('projects.title') }}</h2>
                <p class="project-sub-title">{{ __('projects.subtitle') }}</p>
            </div>
            <div class="projects-grid">

                <a class="project-card" href="https://livquiz.com/" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/livquiz.png" alt="LivQuiz Platform">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">LivQuiz</h4>
                        <p class="project-card-tag">{{ __('projects.livquiz.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.livquiz.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://toolbox.fynanc.com/" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/Fynanc.png" alt="Fynanc Toolbox">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Fynanc Toolbox</h4>
                        <p class="project-card-tag">{{ __('projects.fynanc_toolbox.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.fynanc_toolbox.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://starlighthair.com/" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/Starlight%20hair.png" alt="Starlight Hair">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Starlight Hair</h4>
                        <p class="project-card-tag">{{ __('projects.starlight.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.starlight.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://toolbox.fynanc.com/login/studio" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/Fynanc.png" alt="Fynanc Studio">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Fynanc Studio</h4>
                        <p class="project-card-tag">{{ __('projects.fynanc_studio.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.fynanc_studio.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://edithtrack.com/" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/Edith%20Track.png" alt="Edith Track">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Edith Track</h4>
                        <p class="project-card-tag">{{ __('projects.edith.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.edith.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://toolbox.fynanc.com/" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/Fynanc.png" alt="Personal Bank Dashboard">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Personal Bank Dashboard</h4>
                        <p class="project-card-tag">{{ __('projects.personal_bank.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.personal_bank.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://toolbox.fynanc.com/login/smart-funding-line" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/Fynanc.png" alt="Smart Funding Line">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Smart Funding Line</h4>
                        <p class="project-card-tag">{{ __('projects.smart_funding.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.smart_funding.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://sevenadvancedacademy.com/" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/seven-academy.png" alt="Seven Advanced Academy">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Seven Advanced Academy</h4>
                        <p class="project-card-tag">{{ __('projects.seven_academy.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.seven_academy.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="https://web.payunit.net/" target="_blank" rel="noopener noreferrer">
                    <div class="project-card-img">
                        <img src="./images/payunit.png" alt="PayUnit">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">PayUnit / Group Activa</h4>
                        <p class="project-card-tag">{{ __('projects.payunit.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.payunit.desc') }}</p>
                    </div>
                </a>

                <a class="project-card" href="#">
                    <div class="project-card-img">
                        <img src="./images/second.jpg" alt="Missing Document System">
                        <div class="project-card-overlay"><span>{{ __('projects.view') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span></div>
                    </div>
                    <div class="project-card-body">
                        <h4 class="project-card-title">Missing Document System</h4>
                        <p class="project-card-tag">{{ __('projects.missing_doc.tag') }}</p>
                        <p class="project-card-desc">{{ __('projects.missing_doc.desc') }}</p>
                    </div>
                </a>

            </div>
        </div>
    </section>
    <section id="expertise" class="exp-section">
        <h2 class="exp-title">{{ __('skills.title') }}</h2>
        <div class="exp-advan-box">
            <div class="exp-box">
                <div class="advan-box">
                    <div class="advan-circle">
                        <div class="advan-img-slot">
                            <img class="advan-img advan-img--invert" src="{{ asset('images/react.png') }}" alt="React">
                        </div>
                         <div class="skill-level-badge">
                            <p class="skill-level">{{ __('skills.expert') }}</p>
                         </div>
                    </div>
                    <p class="advan-name">React / React Native</p>
                </div>
            </div>
            <div class="exp-box">
                <div class="advan-box">
                    <div class="advan-circle">
                        <div class="advan-img-slot">
                            <img class="advan-img advan-img--color" src="{{ asset('images/typescript.svg') }}" alt="TypeScript">
                        </div>
                         <div class="skill-level-badge">
                            <p class="skill-level">{{ __('skills.expert') }}</p>
                         </div>
                    </div>
                    <p class="advan-name">TypeScript / JS</p>
                </div>
            </div>
            <div class="exp-box">
                <div class="advan-box">
                    <div class="advan-circle">
                        <div class="advan-img-slot">
                            <img class="advan-img advan-img--invert" src="{{ asset('images/angular-removebg-preview.png') }}" alt="Angular">
                        </div>
                         <div class="skill-level-badge">
                            <p class="skill-level">{{ __('skills.proficient') }}</p>
                         </div>
                    </div>
                    <p class="advan-name">Angular</p>
                </div>
            </div>
            <div class="exp-box">
                <div class="advan-box">
                    <div class="advan-circle">
                        <div class="advan-img-slot">
                            <img class="advan-img advan-img--native" src="{{ asset('images/vuee-removebg-preview.png') }}" alt="Vue.js">
                        </div>
                         <div class="skill-level-badge">
                            <p class="skill-level">{{ __('skills.advanced') }}</p>
                         </div>
                    </div>
                    <p class="advan-name">Vue.js</p>
                </div>
            </div>
            <div class="exp-box">
                <div class="advan-box">
                    <div class="advan-circle">
                        <div class="advan-img-slot">
                            <img class="advan-img advan-img--invert" src="{{ asset('images/laravel.png') }}" alt="Laravel / Node.js">
                        </div>
                         <div class="skill-level-badge">
                            <p class="skill-level">{{ __('skills.expert') }}</p>
                         </div>
                    </div>
                    <p class="advan-name">Laravel / Node.js</p>
                </div>
            </div>
            <div class="exp-box">
                <div class="advan-box">
                    <div class="advan-circle">
                        <div class="advan-img-slot">
                            <img class="advan-img advan-img--native" src="{{ asset('images/download.png') }}" alt="MySQL / MongoDB">
                        </div>
                         <div class="skill-level-badge">
                            <p class="skill-level">{{ __('skills.expert') }}</p>
                         </div>
                    </div>
                    <p class="advan-name">MySQL / MongoDB</p>
                </div>
            </div>
        </div>
    </section>
    <section id="contact" class="contact-section">
       <div class="top-contact-section">
       <h2 class="get-in-touch">{{ __('contact.title') }}</h2>
       <p class="contact-text">
        {{ __('contact.line1') }} <br> {{ __('contact.line2') }} <br> {{ __('contact.line3') }} <br>
      {{ __('contact.line4') }}
       </p>
       <div class="social-media-box">
          <a href="mailto:bangsir61@gmail.com" class="link social-link">
             <i class="fa-solid fa-envelope" aria-hidden="true"></i>
             <span>bangsir61@gmail.com</span>
          </a>
          <a href="https://github.com/bangsiren" target="_blank" rel="noopener noreferrer" class="link social-link">
             <i class="fa-brands fa-github" aria-hidden="true"></i>
             <span>github.com/bangsiren</span>
          </a>
          <a href="tel:+237671862857" class="link social-link">
             <i class="fa-solid fa-phone" aria-hidden="true"></i>
             <span>+237 671 862 857</span>
          </a>
          <a href="https://www.linkedin.com/in/bangsi-rene-3b267b232/" target="_blank" rel="noopener noreferrer" class="link social-link">
             <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
             <span>linkedin.com/in/bangsi-rene</span>
          </a>
       </div>
       </div>
       <div class="form-section">
         <div id="contact-alerts">
         @if (session('contact_success'))
            <p class="form-alert form-alert-success">{{ session('contact_success') }}</p>
         @endif
         @if (session('contact_error'))
            <p class="form-alert form-alert-error">{{ session('contact_error') }}</p>
         @endif
         @if ($errors->any())
            <div class="form-alert form-alert-error">
               <p>{{ __('contact.fix_errors') }}</p>
               <ul>
                  @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                  @endforeach
               </ul>
            </div>
         @endif
         </div>
         <form action="/contact" method="POST" class="form" id="contact-form">
            @csrf
            <div class="input-and-btn-box">
               <div class="inputs-div">
                <div class="inputs-box">
                   <input class="inputs" type="text" placeholder="{{ __('contact.name') }}" name="name" id="name" value="{{ old('name') }}" required>
                   <input class="inputs" type="email" placeholder="{{ __('contact.email') }}" name="email" id="email" value="{{ old('email') }}" required>
                   <input class="inputs" type="text" placeholder="{{ __('contact.subject') }}" name="subject" id="subject" value="{{ old('subject') }}" required>
                   <textarea class="textarea" name="message" id="message" rows="3" placeholder="{{ __('contact.message') }}" required>{{ old('message') }}</textarea>
                </div>
               </div>
               <div class="btn-div">
                 <button class="btn" type="submit" id="contact-submit-btn" data-sending="{{ __('contact.sending') }}">{{ __('contact.send') }}</button>
               </div>
            </div>
            <div class="honeypot" aria-hidden="true">
               <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>
         </form>
       </div>
    </section>
    <footer>
        <div class="copyright">
            &copy; {{ date('Y') }} Bangsi Rene Tang. {{ __('footer.copyright') }}
        </div>
    </footer>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    @vite(['resources/js/app.js', 'resources/js/animations.js'])
</body>
</html>