<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-[10px] bg-navy border border-transparent rounded-lg font-medium text-sm text-white hover:bg-opacity-90 focus:outline-none focus:shadow-[0_0_0_3px_rgba(16,37,66,0.2)] transition-colors duration-150']) }}>
    {{ $slot }}
</button>
