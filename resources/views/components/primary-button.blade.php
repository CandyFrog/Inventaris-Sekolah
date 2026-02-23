<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-8 py-3 bg-[#8FBC8F] text-white font-serif tracking-wide rounded-lg shadow-md hover:bg-[#556B2F] hover:shadow-lg transition-all duration-300 relative overflow-hidden group']) }}>
    {{ $slot }}
</button>
