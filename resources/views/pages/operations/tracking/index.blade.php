@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Cargo Tracking & Customer Statement (SOA)"
            category="Operations & Visibility"
        />

        <livewire:operations.global-tracking-manager :search="request('search')" />
    </div>
@endsection
