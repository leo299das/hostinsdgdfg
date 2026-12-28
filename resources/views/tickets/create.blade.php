@extends('layouts.portal')
@section('title', 'Open Support Ticket — Mine X Hosting')
@section('page_title', 'Open New Ticket')

@section('content')
<div class="card card-pad" style="max-width:700px;">
  <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control" value="{{ old('subject', $prefillSubject) }}" required></div>
    <div class="grid-3">
      <div class="form-group"><label class="form-label">Department</label><select name="department" class="form-control">@foreach(['Technical','Billing','Sales','Refund'] as $d)<option value="{{ $d }}" @selected(old('department', $prefillDept) === $d)>{{ $d }}</option>@endforeach</select></div>
      <div class="form-group"><label class="form-label">Priority</label><select name="priority" class="form-control"><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option></select></div>
      <div class="form-group"><label class="form-label">Related Service</label><select name="service_id" class="form-control"><option value="">None</option>@foreach($services as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
    </div>
    <div class="form-group"><label class="form-label">Message</label><textarea name="message" rows="5" class="form-control" required placeholder="Describe your issue or request clearly...">{{ old('message') }}</textarea></div>
    <div class="form-group"><label class="form-label">Attachment (optional — image, pdf, txt, log, max 5 MB)</label><input type="file" name="attachment" class="form-control" style="padding:7px;"></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button type="submit" class="btn btn-red">Submit Ticket</button>
      <a href="{{ route('tickets.index') }}" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>
@endsection
