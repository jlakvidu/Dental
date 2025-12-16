@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Invoice Details</h1>
    <div class="card">
        <div class="card-header">
            Invoice #{{ $invoice->id }}
        </div>
        <div class="card-body">
            <p><strong>Patient Name:</strong> {{ $invoice->patient->name }}</p>
            <p><strong>Visit Date:</strong> {{ $invoice->visitDate->format('Y-m-d') }}</p>
            <p><strong>Total Amount:</strong> ${{ number_format($invoice->totalAmount, 2) }}</p>
            <p><strong>Advance Amount:</strong> ${{ number_format($invoice->advanceAmount, 2) }}</p>
            <p><strong>Other Notes:</strong> {{ $invoice->otherNote ?? 'N/A' }}</p>
        </div>
    </div>

    <h2>Treatments</h2>
    <ul>
        @forelse ($invoice->invoiceTreatment as $treatment)
            <li>
                <strong>Treatment:</strong> {{ $treatment->treatMent }}<br>
                <strong>Subtype:</strong> {{ $treatment->subCategoryOne->name ?? 'N/A' }}<br>
                <strong>Position:</strong> {{ $treatment->subCategoryTwo->name ?? 'N/A' }}
            </li>
        @empty
            <p>No treatments found for this invoice.</p>
        @endforelse
    </ul>
</div>
@endsection