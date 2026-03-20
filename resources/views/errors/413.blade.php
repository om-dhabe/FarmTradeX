@extends('errors::minimal')

@section('title', __('Payload Too Large'))
@section('code', '413')
@section('message')
    <div class="text-center">
        <h2>Upload Too Large</h2>
        <p class="lead">The files you're trying to upload are too large.</p>
        <div class="alert alert-info mt-4">
            <h5><i class="fas fa-info-circle"></i> Upload Limits:</h5>
            <ul class="text-left">
                <li><strong>Primary Image:</strong> Maximum 2MB</li>
                <li><strong>Gallery Images:</strong> Maximum 2MB per image</li>
                <li><strong>Total Upload:</strong> Maximum 10MB per submission</li>
            </ul>
        </div>
        <div class="mt-4">
            <h6>Tips to reduce file size:</h6>
            <ul class="text-left">
                <li>Compress images using online tools like TinyPNG or Compressor.io</li>
                <li>Resize images to appropriate dimensions (1200x1200px is usually sufficient)</li>
                <li>Convert images to WEBP format for better compression</li>
                <li>Upload fewer images at once</li>
            </ul>
        </div>
        <a href="{{ url()->previous() }}" class="btn btn-primary mt-3">
            <i class="fas fa-arrow-left"></i> Go Back
        </a>
    </div>
@endsection
