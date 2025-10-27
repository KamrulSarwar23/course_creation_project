@extends('layout')

@section('content')
<div class="container py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">{{ $course->title }}</h2>
                        <p class="text-muted mb-0">Category: {{ $course->category }}</p>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h4>Description</h4>
                            <p>{{ $course->description }}</p>
                        </div>

                        @if($course->feature_video_path)
                        <div class="mb-4">
                            <h4>Feature Video</h4>
                            <video controls width="100%" class="rounded">
                                <source src="{{ Storage::url($course->feature_video_path) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        @endif

                        <div class="mb-4">
                            <h4>Modules</h4>
                            @foreach($course->modules as $module)
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h5 class="mb-0">Module {{ $loop->iteration }}: {{ $module->title }}</h5>
                                    </div>
                                    <div class="card-body">
                                        @foreach($module->contents as $content)
                                            <div class="card mb-2">
                                                <div class="card-body">
                                                    <h6 class="card-title">
                                                        Content {{ $loop->iteration }}:
                                                        <span class="badge bg-secondary">{{ ucfirst($content->type) }}</span>
                                                    </h6>
                                                    <p class="card-text">{{ $content->content }}</p>
                                                    @if($content->file_path)
                                                        @if(in_array($content->type, ['image', 'video']))
                                                            @if($content->type === 'image')
                                                                <img src="{{ Storage::url($content->file_path) }}"
                                                                     alt="{{ $content->content }}"
                                                                     class="img-fluid rounded"
                                                                     style="max-height: 300px;">
                                                            @else
                                                                <video controls width="100%" class="rounded">
                                                                    <source src="{{ Storage::url($content->file_path) }}" type="video/mp4">
                                                                    Your browser does not support the video tag.
                                                                </video>
                                                            @endif
                                                        @endif
                                                    @endif
                                                    @if($content->type === 'link')
                                                        <a href="{{ $content->content }}" target="_blank" class="btn btn-primary">
                                                            Visit Link <i class="fas fa-external-link-alt"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="{{ route('courses.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Another Course
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
