@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            :pageTitle="$title ?? 'Master Data & Reference Configuration'"
            category="Master Data & System"
        />

        <livewire:master.master-data-workbench :initialTab="$initialTab ?? 'PORTS'" />
    </div>
@endsection
