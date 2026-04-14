@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border border-taupe rounded-lg px-[14px] py-[10px] text-[15px] text-navy bg-white placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] focus:ring-0']) }}>
