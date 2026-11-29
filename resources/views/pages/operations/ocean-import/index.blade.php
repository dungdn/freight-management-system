@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Ocean Import FCL & Container DEM/DET"
            category="Freight Operations"
        />

        <livewire:operations.container-operations-manager />
    </div>
@endsection
