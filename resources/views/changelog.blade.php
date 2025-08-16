@extends('layouts.akademik')

@section('title', 'Change Log')

@section('content')
    <x-title type="akademik" title="{{ $title }}" />
    <div class="content">
        <div class="block block-transparent">
            <div class="block-content block-content-full">
                {!! $content !!}
            </div>
        </div>
    </div>
@endsection