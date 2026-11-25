@extends('backend.layouts.app')
@section('title', localize_uc('add_new_post'))
@push('css')
    <link href="{{ asset('backend/assets/plugins/Bootstrap-5-Tag-Input/tagsinput.css') }}" rel="stylesheet">
@endpush

@section('content')
    @include('backend.layouts.common.message')

    <div class="k-news-shell">
        <header class="k-news-topbar">
            <div class="k-news-topbar-main">
                <nav aria-label="Breadcrumb" class="k-news-breadcrumb">
                    <a href="{{ route('news.index') }}" class="k-back-link">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        <span>{{ localize_uc('post_list') }}</span>
                    </a>
                    <span class="k-sep" aria-hidden="true">/</span>
                    <span class="k-crumb-current">{{ localize_uc('add_new_post') }}</span>
                </nav>
                <div class="k-news-title-row">
                    <h1 class="k-news-heading">{{ localize_uc('add_new_post') }}</h1>
                    <span class="k-mode-pill k-mode-create">
                        <i class="fas fa-pen-nib" aria-hidden="true"></i>
                        <span>New Article</span>
                    </span>
                </div>
                <p class="k-news-subtitle">
                    Compose your story, attach a 16:9 cover image, verify SEO readiness, and choose immediate or scheduled publication.
                </p>
            </div>

            <div class="k-news-topbar-actions">
                <a href="{{ route('news.index') }}" class="btn btn-light k-btn-ghost">
                    <i class="fas fa-list me-1" aria-hidden="true"></i>
                    <span>{{ localize_uc('post_list') }}</span>
                </a>
                <button type="reset" form="newsDetailsForm" class="btn btn-outline-danger k-btn-reset" title="{{ localize('reset') }}">
                    <i class="fas fa-undo-alt me-1" aria-hidden="true"></i>
                    <span>{{ localize('reset') }}</span>
                </button>
                <button type="submit" form="newsDetailsForm" class="btn btn-success k-btn-primary actionBtn" value="save">
                    <i class="fas fa-check-circle me-1" aria-hidden="true"></i>
                    <span>{{ localize('save') }}</span>
                </button>
            </div>
        </header>

        <form action="{{ route('news.store') }}"
              class="needs-validation"
              data="showCallBackData"
              id="newsDetailsForm"
              aria-labelledby="news-form-heading"
              novalidate=""
              method="POST"
              enctype="multipart/form-data"
              data-default-language-id="{{ old('language_id', get_language_id()) }}">
            @csrf

            <span id="news-form-heading" class="visually-hidden">{{ localize_uc('add_new_post') }}</span>

            @include('news::form')
        </form>
    </div>

    <input type="hidden" id="image_up" value="{{ route('page.ckeditor_upload', ['_token' => csrf_token()]) }}">

    <x-common-modal modalId="report_modal" :modalTitle="localize('Reporter')" modalDialog="modal-md">
        <form action="{{ route('news.storeReport') }}" method="post" class="needs-validation" data="showCallBackReportData" novalidate="">
            @csrf
            <div class="k-modal-fields">
                <div class="form-group mb-3">
                    <label for="reporter_modal_name" class="form-label fw-semibold">
                        {{ localize_uc('name') }} <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="reporter_modal_name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="{{ localize_uc('enter_reporter_name') }}"
                           value="{{ old('name') }}"
                           required>
                    <div class="invalid-feedback error text-danger mt-1">
                        @error('name')
                            {{ $message }}
                        @enderror
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="reporter_modal_designation" class="form-label fw-semibold">
                        {{ localize_uc('designation') }} <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           name="designation"
                           id="reporter_modal_designation"
                           class="form-control @error('designation') is-invalid @enderror"
                           placeholder="{{ localize_uc('enter_designation') }}"
                           value="{{ old('designation') }}"
                           required>
                    <div class="invalid-feedback error text-danger mt-1">
                        @error('designation')
                            {{ $message }}
                        @enderror
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="reporter_modal_photo" class="form-label fw-semibold">
                        {{ localize_uc('photo') }}
                    </label>
                    <input type="file"
                           name="photo"
                           id="reporter_modal_photo"
                           class="form-control @error('photo') is-invalid @enderror"
                           accept="image/*" />
                    <div class="invalid-feedback error text-danger mt-1">
                        @error('photo')
                            {{ $message }}
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="reset" class="btn btn-outline-danger" title="{{ localize('Reset') }}">
                    <i class="fas fa-undo-alt me-1" aria-hidden="true"></i>
                    <span>{{ localize('Reset') }}</span>
                </button>
                <button type="submit" class="btn btn-success px-4" id="blogFormActionBtn">
                    <i class="fas fa-plus me-1" aria-hidden="true"></i>
                    <span>{{ localize('Create') }}</span>
                </button>
            </div>
        </form>
    </x-common-modal>
@endsection

@push('js')
    <script src="{{ asset('backend/assets/plugins/Bootstrap-5-Tag-Input/tagsinput.js') }}"></script>
    <script src="{{ module_asset('News/js/news.js') }}"></script>
@endpush
