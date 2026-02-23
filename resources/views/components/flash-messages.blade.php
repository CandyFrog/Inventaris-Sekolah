@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-24 right-4 z-50 animate-fade-in-left">
        <div
            class="bg-[#FAF9F6] border-l-4 border-[#8FBC8F] text-[#2F4F4F] px-6 py-4 rounded shadow-lg relative flex items-center gap-3">
            <span class="text-2xl">✓</span>
            <div>
                <p class="font-serif font-bold text-sm">Berhasil!</p>
                <p class="font-serif text-sm italic">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="ml-4 text-gray-400 hover:text-gray-600">×</button>
        </div>
    </div>
@endif

@if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-24 right-4 z-50 animate-fade-in-left">
        <div
            class="bg-[#FAF9F6] border-l-4 border-red-500 text-red-700 px-6 py-4 rounded shadow-lg relative flex items-center gap-3">
            <span class="text-2xl">✕</span>
            <div>
                <p class="font-serif font-bold text-sm">Kesalahan!</p>
                <p class="font-serif text-sm italic">{{ session('error') }}</p>
            </div>
            <button @click="show = false" class="ml-4 text-red-400 hover:text-red-600">×</button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div x-data="{ show: true }" x-show="show" class="fixed top-24 right-4 z-50 animate-fade-in-left">
        <div class="bg-[#FAF9F6] border-l-4 border-red-500 text-red-700 px-6 py-4 rounded shadow-lg relative">
            <div class="flex items-center gap-3 mb-2">
                <span class="text-2xl">⚠</span>
                <p class="font-serif font-bold text-sm">Perhatian!</p>
            </div>
            <ul class="list-disc list-inside text-sm font-serif italic ml-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button @click="show = false" class="absolute top-2 right-2 text-red-400 hover:text-red-600">×</button>
        </div>
    </div>
@endif