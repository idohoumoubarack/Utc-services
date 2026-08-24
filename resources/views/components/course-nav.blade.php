<nav class="sticky top-20 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm" x-data="{ activeSection: 'outcomes' }" @scroll.window="updateActiveSection()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center overflow-x-auto no-scrollbar">
            <a href="#outcomes" @click="activeSection = 'outcomes'" :class="{ 'text-primary border-accent': activeSection === 'outcomes', 'text-gray-500 border-transparent hover:text-primary': activeSection !== 'outcomes' }" class="px-6 py-4 text-sm font-semibold whitespace-nowrap border-b-2 transition-all duration-300">
                Compétences
            </a>
            <a href="#syllabus" @click="activeSection = 'syllabus'" :class="{ 'text-primary border-accent': activeSection === 'syllabus', 'text-gray-500 border-transparent hover:text-primary': activeSection !== 'syllabus' }" class="px-6 py-4 text-sm font-semibold whitespace-nowrap border-b-2 transition-all duration-300">
                Programme
            </a>
            <a href="#mentor" @click="activeSection = 'mentor'" :class="{ 'text-primary border-accent': activeSection === 'mentor', 'text-gray-500 border-transparent hover:text-primary': activeSection !== 'mentor' }" class="px-6 py-4 text-sm font-semibold whitespace-nowrap border-b-2 transition-all duration-300">
                Mentor
            </a>
            <a href="#testimonials" @click="activeSection = 'testimonials'" :class="{ 'text-primary border-accent': activeSection === 'testimonials', 'text-gray-500 border-transparent hover:text-primary': activeSection !== 'testimonials' }" class="px-6 py-4 text-sm font-semibold whitespace-nowrap border-b-2 transition-all duration-300">
                Témoignages
            </a>
            <a href="#pricing" @click="activeSection = 'pricing'" :class="{ 'text-primary border-accent': activeSection === 'pricing', 'text-gray-500 border-transparent hover:text-primary': activeSection !== 'pricing' }" class="px-6 py-4 text-sm font-semibold whitespace-nowrap border-b-2 transition-all duration-300">
                Tarifs
            </a>
            <a href="#faq" @click="activeSection = 'faq'" :class="{ 'text-primary border-accent': activeSection === 'faq', 'text-gray-500 border-transparent hover:text-primary': activeSection !== 'faq' }" class="px-6 py-4 text-sm font-semibold whitespace-nowrap border-b-2 transition-all duration-300">
                FAQ
            </a>
        </div>
    </div>
</nav>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
