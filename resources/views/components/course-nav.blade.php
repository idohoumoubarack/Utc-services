@php
    $sections = [
        ['id' => 'outcomes', 'label' => 'Compétences', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['id' => 'syllabus', 'label' => 'Programme', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['id' => 'mentor', 'label' => 'Mentor', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['id' => 'testimonials', 'label' => 'Témoignages', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
        ['id' => 'pricing', 'label' => 'Tarifs', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['id' => 'faq', 'label' => 'FAQ', 'icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];

    // Extraire les IDs en PHP pour les passer proprement à Alpine
    $sectionIds = array_column($sections, 'id');
@endphp

<nav
    class="sticky top-20 z-40 bg-surface/95 backdrop-blur-md border-b border-border shadow-sm"
    x-data="{
        activeSection: '{{ $sectionIds[0] }}',
        sectionIds: @js($sectionIds),
        init() {
            this.setupIntersectionObserver();
        },
        setupIntersectionObserver() {
            const observerOptions = {
                root: null,
                rootMargin: '-100px 0px -60% 0px',
                threshold: 0
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.activeSection = entry.target.id;
                        this.scrollToActiveTab(entry.target.id);
                    }
                });
            }, observerOptions);

            this.sectionIds.forEach(id => {
                const section = document.getElementById(id);
                if (section) {
                    observer.observe(section);
                }
            });
        },
        scrollToActiveTab(sectionId) {
            const activeTab = this.$refs.nav.querySelector('[data-section=\"' + sectionId + '\"]');
            if (activeTab) {
                activeTab.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                    inline: 'center'
                });
            }
        }
    }"
    x-ref="nav"
    role="tablist"
    aria-label="Navigation des sections de la formation"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center overflow-x-auto no-scrollbar gap-1">
            @foreach($sections as $section)
                <a
                    href="#{{ $section['id'] }}"
                    data-section="{{ $section['id'] }}"
                    @click.prevent="
                        activeSection = '{{ $section['id'] }}';
                        document.getElementById('{{ $section['id'] }}')?.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    "
                    :class="activeSection === '{{ $section['id'] }}'
                        ? 'text-academy-primary border-academy-accent bg-academy-accent/5'
                        : 'text-text-muted border-transparent hover:text-academy-primary hover:bg-academy-primary/5'"
                    class="group relative flex items-center space-x-2 px-4 py-3.5 text-sm font-display font-semibold whitespace-nowrap border-b-2 transition-all duration-300 rounded-t-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                    role="tab"
                    :aria-selected="activeSection === '{{ $section['id'] }}' ? 'true' : 'false'"
                    aria-controls="{{ $section['id'] }}"
                    tabindex="0"
                >
                    <!-- Icône (visible uniquement au hover ou actif) -->
                    <svg
                        class="w-4 h-4 flex-shrink-0 transition-all duration-300"
                        :class="activeSection === '{{ $section['id'] }}'
                            ? 'text-academy-accent opacity-100'
                            : 'text-text-muted opacity-0 group-hover:opacity-100 group-hover:text-academy-accent'"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $section['icon'] }}"/>
                    </svg>

                    <span>{{ $section['label'] }}</span>

                    <!-- Indicateur actif animé (point doré) -->
                    <span
                        x-show="activeSection === '{{ $section['id'] }}'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-0"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="absolute -top-1 right-2 w-1.5 h-1.5 bg-academy-accent rounded-full shadow-[0_0_8px_rgba(252,215,11,0.6)]"
                        aria-hidden="true"
                    ></span>
                </a>
            @endforeach
        </div>
    </div>
</nav>

{{-- Styles pour masquer la scrollbar tout en conservant le scroll --}}
<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* Smooth scroll global pour les ancres */
    html {
        scroll-behavior: smooth;
    }

    /* Compensation de la navbar sticky pour les ancres */
    [id] {
        scroll-margin-top: 140px;
    }
</style>
