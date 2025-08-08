@extends('admin.layout.app')

@section('title', 'Edit Galeri')

@section('content')
<div class="bg-white w-full px-4 py-4 border-b">
    <h1 class="text-xl font-medium">Edit Galeri</h1>
</div>

<div class="p-4 bg-gray-50">
    @include('admin.gallery.partials.edit-form', ['galeri' => $galeri])
</div>
@endsection

@push('scripts')
@include('admin.gallery.partials.image-viewer')
@endpush 