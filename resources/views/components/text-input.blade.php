@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full bg-[#FAF9F6] border-b-2 border-[#8FBC8F]/50 focus:border-[#556B2F] outline-none px-4 py-3 transition-colors placeholder:text-gray-400/70 font-serif text-[#2F4F4F] shadow-sm']) }}>
