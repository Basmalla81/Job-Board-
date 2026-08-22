@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#D9DAD0] bg-white text-ink focus:border-forest-500 focus:ring-forest-500 rounded-lg shadow-sm']) }}>
