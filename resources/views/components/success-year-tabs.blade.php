@props(['years', 'defaultYear'])

<div class="sticky top-20 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm"
     x-data="{ activeYear: '{{ $defaultYear }}' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-center space-x-2 py-4 overflow-x-auto no-scrollbar">
            @foreach($years as $year)
                <button
                    @click="activeYear = '{{ $year }}'"
                    :class="{
                        'bg-primary text-white shadow-lg': activeYear === '{{ $year }}',
                        'bg-gray-100 text-gray-600 hover:bg-gray-200': activeYear !== '{{ $year }}'
                    }"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 whitespace-nowrap"
                    :aria-selected="activeYear === '{{ $year }}'"
                    role="tab"
                >
                    Promotion {{ $year }}
                </button>
            @endforeach
        </div>
    </div>
</div>
