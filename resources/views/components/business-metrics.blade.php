<section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-gray-100">
            @foreach($metrics as $index => $metric)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-2">{{ $metric['value'] }}</div>
                    <div class="text-sm text-gray-500 font-medium">{{ $metric['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>