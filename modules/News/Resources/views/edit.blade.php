@extends('backend.layouts.app')
@section('title', localize_uc('update_post'))
@push('css')
    <link href="{{ asset('backend/assets/plugins/Bootstrap-5-Tag-Input/tagsinput.css') }}" rel="stylesheet">
@endpush

@section('content')
    @include('backend.layouts.common.message')

    @php
        $isScheduled = isset($newsMst) && $newsMst->status == 1 && $newsMst->publish_date && $newsMst->publish_date->isFuture();
        $isLive = isset($newsMst) && $newsMst->status == 1 && (!$newsMst->publish_date || !$newsMst->publish_date->isFuture());
        $liveUrl = null;
        if (isset($newsMst) && $newsMst->encode_title) {
            $appSettings = \Modules\Setting\Entities\Application::first();
            $langPrefix = ($appSettings && $newsMst->language && $appSettings->language_id != $newsMst->language->id)
                ? $newsMst->language->value . '/'
                : '';
            $liveUrl = __url($langPrefix . $newsMst->encode_title);
        }
    @endphp

    <div class="k-news-shell">
        <header class="k-news-topbar">
            <div class="k-news-topbar-main">
                <nav aria-label="Breadcrumb" class="k-news-breadcrumb">
                    <a href="{{ route('news.index') }}" class="k-back-link">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        <span>{{ localize_uc('post_list') }}</span>
                    </a>
                    <span class="k-sep" aria-hidden="true">/</span>
                    <span class="k-crumb-current">{{ localize_uc('update_post') }} #{{ $newsMst->id }}</span>
                </nav>

                <div class="k-news-title-row">
                    <h1 class="k-news-heading">{{ localize_uc('update_post') }}</h1>
                    @if ($isScheduled)
                        <span class="k-mode-pill k-mode-scheduled">
                            <i class="fas fa-clock" aria-hidden="true"></i>
                            <span>{{ localize('scheduled') ?: 'Scheduled' }}</span>
                        </span>
                    @elseif ($isLive)
                        <span class="k-mode-pill k-mode-published">
                            <i class="fas fa-check-circle" aria-hidden="true"></i>
                            <span>{{ localize('publish') ?: 'Published' }}</span>
                        </span>
                    @else
                        <span class="k-mode-pill k-mode-draft">
                            <i class="fas fa-file-alt" aria-hidden="true"></i>
                            <span>{{ localize('draft') ?: 'Draft (Unpublished)' }}</span>
                        </span>
                    @endif
                </div>

                <div class="k-edit-meta-strip">
                    @if ($newsMst->title)
                        <span class="k-meta-title" title="{{ strip_tags(htmlspecialchars_decode($newsMst->title)) }}">
                            {{ Str::limit(strip_tags(htmlspecialchars_decode($newsMst->title)), 90) }}
                        </span>
                    @endif
                    @if ($newsMst->updated_at)
                        <span class="k-meta-chip">
                            <i class="far fa-clock" aria-hidden="true"></i>
                            <span>Updated {{ $newsMst->updated_at->format('d M Y, h:i A') }}</span>
                        </span>
                    @endif
                    @if (isset($newsMst->reader_hit))
                        <span class="k-meta-chip">
                            <i class="far fa-eye" aria-hidden="true"></i>
                            <span>{{ number_format((int) $newsMst->reader_hit) }} {{ localize('views') ?: 'views' }}</span>
                        </span>
                    @endif
                </div>
            </div>

            <div class="k-news-topbar-actions">
                @if ($liveUrl && $isLive)
                    <a href="{{ $liveUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary k-btn-ghost">
                        <i class="fas fa-external-link-alt me-1" aria-hidden="true"></i>
                        <span>{{ localize('view') ?: 'View Live' }}</span>
                    </a>
                @endif
                <a href="{{ route('news.index') }}" class="btn btn-light k-btn-ghost">
                    <i class="fas fa-list me-1" aria-hidden="true"></i>
                    <span>{{ localize_uc('post_list') }}</span>
                </a>
                <button type="reset" form="newsDetailsForm" class="btn btn-outline-danger k-btn-reset" title="{{ localize('reset') }}">
                    <i class="fas fa-undo-alt me-1" aria-hidden="true"></i>
                    <span>{{ localize('reset') }}</span>
                </button>
                <button type="submit" form="newsDetailsForm" class="btn btn-success k-btn-primary actionBtn" value="update">
                    <i class="fas fa-save me-1" aria-hidden="true"></i>
                    <span>{{ localize('update') }}</span>
                </button>
            </div>
        </header>

        <div class="k-edit-tabs-wrap">
            <ul class="nav k-segmented-tabs" id="newsEditTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="edit-form-tab" data-bs-toggle="tab" data-bs-target="#edit-form-pane" type="button" role="tab" aria-controls="edit-form-pane" aria-selected="true">
                        <i class="fas fa-edit me-1" aria-hidden="true"></i>
                        <span>{{ localize_uc('update_post') }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history-pane" type="button" role="tab" aria-controls="history-pane" aria-selected="false">
                        <i class="fas fa-history me-1" aria-hidden="true"></i>
                        <span>History (পরিবর্তন ইতিহাস)</span>
                        @if(isset($activities) && count($activities) > 0)
                            <span class="k-tab-count">{{ count($activities) }}</span>
                        @endif
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="newsEditTabContent">
            <div class="tab-pane fade show active" id="edit-form-pane" role="tabpanel" aria-labelledby="edit-form-tab">
                <form action="{{ route('news.update', ['news' => $newsMst->id]) }}"
                      class="needs-validation"
                      data="showCallBackUpdateData"
                      id="newsDetailsForm"
                      aria-labelledby="news-form-heading"
                      novalidate=""
                      method="POST"
                      enctype="multipart/form-data"
                      data-redirect-url="{{ route('news.index') }}"
                      data-default-language-id="{{ old('language_id', $newsMst->language_id ?? get_language_id()) }}">
                    @csrf
                    @method('patch')

                    <span id="news-form-heading" class="visually-hidden">{{ localize_uc('update_post') }}</span>

                    @include('news::form')
                </form>
            </div>

            <div class="tab-pane fade" id="history-pane" role="tabpanel" aria-labelledby="history-tab">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h2 class="k-card-title">
                                <i class="fas fa-history text-primary me-2" aria-hidden="true"></i>Revision History (পরিবর্তন ইতিহাস)
                            </h2>
                            <p class="k-card-sub mb-0">Audit log of field updates, status changes, and editorial revisions.</p>
                        </div>
                    </div>
                    <div class="k-card-body">
                        @include('news::post.history', ['activities' => $activities ?? collect()])
                    </div>
                </div>
            </div>
        </div>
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
