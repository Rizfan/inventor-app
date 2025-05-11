<button {{ $attributes->merge(['class' => 'inline-block px-6 py-3 font-bold text-center text-white  align-middle transition-all rounded-lg cursor-pointer bg-gradient-to-tl from-green-600 to-lime-400 leading-pro text-xs ease-soft-in tracking-tight-soft shadow-soft-md bg-150 bg-x-25 hover:scale-102 active:opacity-85 hover:shadow-soft-xs']) }}>
    {{ $slot }}
</button>