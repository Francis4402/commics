@extends('layouts.app')

@section('title', $pageTitle . ' | ' . config('app.name', 'HComicx'))
@section('meta_description', $pageDescription)
@section('meta_robots', 'index,follow')
@section('canonical', url()->current())

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="rounded-2xl bg-[#111115] border border-zinc-800/90 p-6 sm:p-10 shadow-2xl">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-zinc-800">
            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ $pageTitle }}</h1>
        </div>
        <div class="space-y-5 text-sm sm:text-base text-zinc-300 leading-relaxed">
            {!! $pageBody !!}
        </div>
    </div>
</div>
@endsection
