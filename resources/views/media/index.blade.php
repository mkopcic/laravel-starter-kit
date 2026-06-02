@extends('layouts.app')
@section('title', 'Media Library')
@section('content')
<div class="page-header mt-4">
    <div class="row align-items-center">
        <div class="col"><h2 class="page-title">Media Library</h2></div>
    </div>
</div>
<div class="row row-cards mt-3">
    @forelse($media as $item)
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card">
            <div class="card-img-top" style="height:120px;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#f1f3f5">
                @if(str_starts_with($item->mime_type, 'image'))
                    <img src="{{ $item->getUrl() }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->file_name }}">
                @else
                    <i class="ti ti-file opacity-25" style="font-size:3rem"></i>
                @endif
            </div>
            <div class="card-body p-2">
                <div class="small text-truncate">{{ $item->file_name }}</div>
                <div class="small opacity-50">{{ $item->human_readable_size }}</div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="empty"><p class="empty-title">No media yet</p></div>
    </div>
    @endforelse
</div>
@endsection
