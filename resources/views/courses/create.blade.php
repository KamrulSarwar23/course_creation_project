@extends('layout')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">Create New Course</h2>
                    </div>
                    <div class="card-body">
                        <form id="courseForm" enctype="multipart/form-data">
                            @csrf

                            <!-- Course Basic Information -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h4 class="border-bottom pb-2">Course Information</h4>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Course Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category *</label>
                                        <input type="text" class="form-control" id="category" name="category" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description *</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="feature_video" class="form-label">Feature Video</label>
                                        <input type="file" class="form-control" id="feature_video" name="feature_video" accept="video/*">
                                        <div class="form-text">Supported formats: MP4, AVI, MOV, WMV (Max: 100MB)</div>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modules Section -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4 class="mb-0">Course Modules</h4>
                                        <button type="button" class="btn btn-primary" id="addModule">
                                            <i class="fas fa-plus"></i> Add Module
                                        </button>
                                    </div>
                                    <div id="modulesContainer">
                                        <!-- Modules will be added here dynamically -->
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-success btn-lg w-100" id="submitBtn">
                                        <i class="fas fa-save"></i> Create Course
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

