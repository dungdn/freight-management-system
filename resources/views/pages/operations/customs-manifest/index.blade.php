@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Vietnam Customs E-Manifest & EDIFACT"
            category="Freight Operations"
        />

        <livewire:operations.customs-manifest-manager />
    </div>
@endsection
