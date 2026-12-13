<h1>New website enquiry</h1>
<p><strong>From:</strong> {{ $enquiry->name }} ({{ $enquiry->email }})</p>
<p><strong>Area:</strong> {{ $enquiry->enquiry_area }}</p>
@if ($enquiry->organisation)<p><strong>Organisation:</strong> {{ $enquiry->organisation }}</p>@endif
@if ($enquiry->phone)<p><strong>Phone:</strong> {{ $enquiry->phone }}</p>@endif
<p><strong>Subject:</strong> {{ $enquiry->subject }}</p>
<div style="white-space: pre-wrap">{{ $enquiry->message }}</div>
<p><a href="{{ \App\Filament\Resources\ContactMessageResource::getUrl('edit', ['record' => $enquiry]) }}">Review this enquiry in the admin inbox</a></p>
<p>Reply to this email to respond to the sender.</p>
