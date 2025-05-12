@props(['color' => 'primary'])
@php
switch ($color) {
case 'primary':
$class = 'py-2.2 px-3.6 text-xs rounded-1.8 inline-block whitespace-nowrap text-center bg-sky-200 text-cyan-600 align-baseline font-bold uppercase leading-none';
break;
case 'success':
$class = 'py-2.2 px-3.6 text-xs rounded-1.8 inline-block whitespace-nowrap text-center bg-lime-200 text-lime-600 align-baseline font-bold uppercase leading-none';
break;
case 'danger':
$class = 'py-2.2 px-3.6 text-xs rounded-1.8 inline-block whitespace-nowrap text-center bg-red-200 text-red-700 align-baseline font-bold uppercase leading-none';
break;
case 'gray':
$class = 'py-2.2 px-3.6 text-xs rounded-1.8 inline-block whitespace-nowrap text-center bg-white text-slate-700 align-baseline font-bold uppercase leading-none';
break;
case 'warning':
$class = 'py-2.2 px-3.6 text-xs rounded-1.8 inline-block whitespace-nowrap text-center bg-orange-50 text-amber-400 align-baseline font-bold uppercase leading-none';
break;
case 'dark':
$class = 'py-2.2 px-3.6 text-xs rounded-1.8 inline-block whitespace-nowrap text-center bg-slate-650 text-slate-750 align-baseline font-bold uppercase leading-none';
break;
case 'none':
default:
$class = 'py-2.2 px-3.6 text-xs rounded-1.8 inline-block whitespace-nowrap text-center bg-lime-200 text-lime-600 align-baseline font-bold uppercase leading-none';
break;
}
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
    {{$slot}}
</span>