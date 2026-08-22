<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-secondary focus:outline-none focus:ring-2 focus:ring-forest-500 focus:ring-offset-2 disabled:opacity-40']) }}>
    {{ $slot }}
</button>
