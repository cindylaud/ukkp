@extends('layouts.app')

@section('title','Direct Messages')

@section('content')
<div class="container py-4">
  <div class="row">
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5>Compose</h5>
          <form action="{{ route('dm.send') }}" method="POST">
            @csrf
            <div class="mb-2">
              <label class="form-label">Kepada (ID user)</label>
              <input name="receiver_id" class="form-control" />
            </div>
            <div class="mb-2">
              <label class="form-label">Pesan</label>
              <textarea name="body" rows="4" class="form-control"></textarea>
            </div>
            <button class="btn btn-primary">Kirim</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <div class="card">
        <div class="card-header">Inbox</div>
        <div class="card-body">
          @if($inbox->count())
            @foreach($inbox as $msg)
              <div class="mb-3">
                <div class="fw-semibold">Dari: {{ $msg->sender?->nama ?? $msg->sender?->username ?? 'System' }}</div>
                <div class="small text-muted">{{ $msg->created_at?->format('d M Y H:i') }}</div>
                <div class="mt-1">{{ $msg->body }}</div>
              </div>
              <hr />
            @endforeach
            <div class="mt-3">{{ $inbox->links() }}</div>
          @else
            <div class="text-center py-4">Inbox kosong</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
