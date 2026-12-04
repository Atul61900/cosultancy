@extends('admin.layout')

@section('title', 'Test Preparation | EDUCITY Admin')
@section('heading', 'Test preparation content')

@section('content')
    <style>
        .form-title { margin: 28px 0 12px; font-size: 18px; }
        .form-title:first-of-type { margin-top: 0; }
        .form-note { margin: 0 0 16px; color: #66748d; font-size: 13px; }
        .exam-block { margin-bottom: 14px; border: 1px solid #e3e8f0; border-radius: 12px; background: #fff; }
        .exam-block summary { display: flex; align-items: center; gap: 10px; padding: 15px 16px; cursor: pointer; font-size: 16px; font-weight: 800; }
        .exam-block summary small { margin-left: auto; color: #66748d; font-size: 12px; font-weight: 600; }
        .exam-body { padding: 6px 16px 18px; border-top: 1px solid #edf0f5; }
        .section-block { margin-top: 16px; padding: 16px; border: 1px dashed #cfd8e6; border-radius: 10px; background: #fbfcfe; }
        .section-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .section-head strong { font-size: 14px; }
        .exam-toolbar { margin-top: 4px; }
        .field textarea { min-height: 90px; }
        .field input[type="file"] { padding: 8px 10px; background: #f8fafc; cursor: pointer; }
    </style>

    <div class="page-head">
        <div>
            <h2>Test preparation page</h2>
            <p>Every heading, paragraph, list and table on <strong>/test-preparation</strong> is edited here. Changes appear on the website after saving.</p>
        </div>
    </div>

    <form class="card card-pad" method="POST" action="{{ route('admin.test-preparation.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h3 class="form-title">Page header and introduction</h3>
        <div class="form-grid">
            <div class="field">
                <label for="eyebrow">Eyebrow label</label>
                <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $settings->eyebrow) }}">
            </div>
            <div class="field">
                <label for="intro_eyebrow">Intro eyebrow</label>
                <input id="intro_eyebrow" type="text" name="intro_eyebrow" value="{{ old('intro_eyebrow', $settings->intro_eyebrow) }}">
            </div>
            <div class="field">
                <label for="hero_title">Hero title</label>
                <input id="hero_title" type="text" name="hero_title" value="{{ old('hero_title', $settings->hero_title) }}">
                <p class="field-help">Plain text before the italic accent. Keep the trailing space, e.g. "Prepare with ".</p>
            </div>
            <div class="field">
                <label for="hero_accent">Hero accent</label>
                <input id="hero_accent" type="text" name="hero_accent" value="{{ old('hero_accent', $settings->hero_accent) }}">
                <p class="field-help">Italic serif text that follows the hero title, e.g. "Confidence."</p>
            </div>
            <div class="field field-wide">
                <label for="description">Hero description</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $settings->description) }}</textarea>
            </div>
            <div class="field field-wide">
                <label for="hero_image">Hero image</label>
                @php
                    $heroImageValue = old('hero_image', $settings->hero_image);
                @endphp
                <input id="hero_image" type="text" name="hero_image" value="{{ $heroImageValue }}" placeholder="Paste an image URL" data-preview-url="hero-image-preview">
                <input id="hero_image_file" type="file" name="hero_image_file" accept="image/jpeg,image/png,image/webp" data-preview="hero-image-preview" data-url="hero_image">
                <div class="image-tools">
                    <img class="image-preview" id="hero-image-preview" src="{{ $heroImageValue }}" alt="Hero image preview" @if (! $heroImageValue) hidden @endif>
                </div>
                <p class="field-help">Paste an image URL or choose a JPG, PNG or WebP file (max 2 MB). Uploading a file replaces the URL. Leave blank to use the default image.</p>
            </div>
            <div class="field field-wide">
                <label for="intro">Intro text</label>
                <textarea id="intro" name="intro" rows="5">{{ old('intro', $settings->intro) }}</textarea>
            </div>
            <div class="field">
                <label for="disclaimer_title">Notice heading</label>
                <input id="disclaimer_title" type="text" name="disclaimer_title" value="{{ old('disclaimer_title', $settings->disclaimer_title) }}">
            </div>
            <div class="field">
                <label for="cta_title">CTA heading</label>
                <input id="cta_title" type="text" name="cta_title" value="{{ old('cta_title', $settings->cta_title) }}">
            </div>
            <div class="field field-wide">
                <label for="disclaimer">Notice text</label>
                <textarea id="disclaimer" name="disclaimer" rows="3">{{ old('disclaimer', $settings->disclaimer) }}</textarea>
            </div>
            <div class="field field-wide">
                <label for="cta_text">CTA text</label>
                <textarea id="cta_text" name="cta_text" rows="3">{{ old('cta_text', $settings->cta_text) }}</textarea>
            </div>
        </div>

        <h3 class="form-title">Tests</h3>
        <p class="form-note">Each test appears as a section on the page. Use the textareas below; blank lines separate paragraphs and each line becomes a bullet, note or table row.</p>

        @foreach ($exams as $i => $exam)
            @php
                $introValue = old("exams.$i.intro");
                if ($introValue === null) {
                    $introValue = implode("\n\n", $exam->intro ?? []);
                }

                $statsValue = old("exams.$i.stats");
                if ($statsValue === null) {
                    $statsValue = implode("\n", array_map(
                        fn ($stat) => trim(($stat['label'] ?? '').' | '.($stat['value'] ?? '')),
                        $exam->stats ?? [],
                    ));
                }

                $sectionSource = old("exams.$i.sections");
                $sectionRows = [];

                if (is_array($sectionSource)) {
                    foreach ($sectionSource as $key => $item) {
                        $sectionRows[$key] = [
                            'title' => (string) ($item['title'] ?? ''),
                            'paragraphs' => (string) ($item['paragraphs'] ?? ''),
                            'bullets' => (string) ($item['bullets'] ?? ''),
                            'notes' => (string) ($item['notes'] ?? ''),
                            'table_columns' => (string) ($item['table_columns'] ?? ''),
                            'table_rows' => (string) ($item['table_rows'] ?? ''),
                            'table_caption' => (string) ($item['table_caption'] ?? ''),
                        ];
                    }
                } else {
                    foreach (($exam->sections ?? []) as $key => $section) {
                        $table = is_array($section['table'] ?? null) ? $section['table'] : null;
                        $sectionRows[$key] = [
                            'title' => (string) ($section['title'] ?? ''),
                            'paragraphs' => implode("\n\n", $section['paragraphs'] ?? []),
                            'bullets' => implode("\n", $section['bullets'] ?? []),
                            'notes' => implode("\n", $section['notes'] ?? []),
                            'table_columns' => $table ? implode(' | ', $table['columns'] ?? []) : '',
                            'table_rows' => $table ? implode("\n", array_map(fn ($row) => implode(' | ', (array) $row), $table['rows'] ?? [])) : '',
                            'table_caption' => (string) ($table['caption'] ?? ''),
                        ];
                    }
                }
            @endphp

            <details class="exam-block" @if ($loop->first || $errors->any()) open @endif>
                <summary>
                    {{ $exam->name }}
                    <small>{{ $exam->slug }} &middot; {{ ucfirst($exam->status) }} &middot; order {{ $exam->sort_order }}</small>
                </summary>

                <div class="exam-body">
                    <input type="hidden" name="exams[{{ $i }}][id]" value="{{ $exam->id }}">

                    <div class="form-grid">
                        <div class="field">
                            <label for="exam-{{ $i }}-name">Test name *</label>
                            <input id="exam-{{ $i }}-name" type="text" name="exams[{{ $i }}][name]" value="{{ old("exams.$i.name", $exam->name) }}" required>
                        </div>
                        <div class="field">
                            <label for="exam-{{ $i }}-article">Article used before the test name</label>
                            <select id="exam-{{ $i }}-article" name="exams[{{ $i }}][article]">
                                <option value="a" @selected(old("exams.$i.article", $exam->article) === 'a')>a (a TOEFL)</option>
                                <option value="an" @selected(old("exams.$i.article", $exam->article) === 'an')>an (an IELTS)</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="exam-{{ $i }}-short">Short summary</label>
                            <input id="exam-{{ $i }}-short" type="text" name="exams[{{ $i }}][short]" value="{{ old("exams.$i.short", $exam->short) }}">
                            <p class="field-help">Tooltip shown on the test shortcut chips.</p>
                        </div>
                        <div class="field">
                            <label for="exam-{{ $i }}-headline">Headline</label>
                            <input id="exam-{{ $i }}-headline" type="text" name="exams[{{ $i }}][headline]" value="{{ old("exams.$i.headline", $exam->headline) }}">
                        </div>
                        <div class="field field-wide">
                            <label for="exam-{{ $i }}-image">Test image</label>
                            @php
                                $examImageValue = old("exams.$i.image", $exam->image);
                            @endphp
                            <input id="exam-{{ $i }}-image" type="text" name="exams[{{ $i }}][image]" value="{{ $examImageValue }}" placeholder="Paste an image URL" data-preview-url="exam-{{ $i }}-image-preview">
                            <input id="exam-{{ $i }}-image-file" type="file" name="exams[{{ $i }}][image_file]" accept="image/jpeg,image/png,image/webp" data-preview="exam-{{ $i }}-image-preview" data-url="exam-{{ $i }}-image">
                            <div class="image-tools">
                                <img class="image-preview" id="exam-{{ $i }}-image-preview" src="{{ $examImageValue }}" alt="{{ $exam->name }} image preview" @if (! $examImageValue) hidden @endif>
                            </div>
                            <p class="field-help">Paste an image URL or upload a JPG, PNG or WebP file (max 2 MB). Uploading a file replaces the URL.</p>
                        </div>
                        <div class="field">
                            <label for="exam-{{ $i }}-sort">Sort order</label>
                            <input id="exam-{{ $i }}-sort" type="number" min="0" name="exams[{{ $i }}][sort_order]" value="{{ old("exams.$i.sort_order", $exam->sort_order) }}">
                        </div>
                        <div class="field">
                            <label for="exam-{{ $i }}-status">Status</label>
                            <select id="exam-{{ $i }}-status" name="exams[{{ $i }}][status]">
                                <option value="active" @selected(old("exams.$i.status", $exam->status) === 'active')>Active (shown on the site)</option>
                                <option value="draft" @selected(old("exams.$i.status", $exam->status) === 'draft')>Draft (hidden)</option>
                            </select>
                        </div>
                        <div class="field field-wide">
                            <label for="exam-{{ $i }}-intro">Intro paragraphs</label>
                            <textarea id="exam-{{ $i }}-intro" name="exams[{{ $i }}][intro]" rows="5">{{ $introValue }}</textarea>
                            <p class="field-help">Separate paragraphs with a blank line.</p>
                        </div>
                        <div class="field field-wide">
                            <label for="exam-{{ $i }}-stats">Quick stats</label>
                            <textarea id="exam-{{ $i }}-stats" name="exams[{{ $i }}][stats]" rows="4">{{ $statsValue }}</textarea>
                            <p class="field-help">One per line as <strong>Label | Value</strong>, e.g. <code>Total time | 3 hr 30 min</code>.</p>
                        </div>
                    </div>

                    <div id="sections-{{ $i }}">
                        @foreach ($sectionRows as $key => $section)
                            @include('admin.test-preparation.partials.section', [
                                'examIndex' => $i,
                                'sectionKey' => $key,
                                'section' => $section,
                            ])
                        @endforeach
                    </div>

                    <div class="exam-toolbar">
                        <button type="button" class="btn btn-sm add-section" data-exam-index="{{ $i }}">+ Add section</button>
                    </div>
                </div>
            </details>
        @endforeach

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Save test preparation content</button>
            <a class="btn" href="{{ route('admin.test-preparation.edit') }}">Cancel</a>
        </div>
    </form>

    <template id="section-template">
        <div class="section-block">
            <div class="section-head">
                <strong>New section</strong>
                <button type="button" class="btn btn-sm remove-section">Remove</button>
            </div>
            <div class="form-grid">
                <div class="field field-wide">
                    <label>Section title</label>
                    <input type="text" name="exams[__EXAM__][sections][__SECTION__][title]" value="">
                </div>
                <div class="field field-wide">
                    <label>Paragraphs</label>
                    <textarea name="exams[__EXAM__][sections][__SECTION__][paragraphs]" rows="4"></textarea>
                </div>
                <div class="field field-wide">
                    <label>Bullets (one per line)</label>
                    <textarea name="exams[__EXAM__][sections][__SECTION__][bullets]" rows="4"></textarea>
                </div>
                <div class="field field-wide">
                    <label>Notes (one per line)</label>
                    <textarea name="exams[__EXAM__][sections][__SECTION__][notes]" rows="3"></textarea>
                </div>
                <div class="field field-wide">
                    <label>Table columns</label>
                    <input type="text" name="exams[__EXAM__][sections][__SECTION__][table_columns]" value="">
                </div>
                <div class="field field-wide">
                    <label>Table rows (one per line)</label>
                    <textarea name="exams[__EXAM__][sections][__SECTION__][table_rows]" rows="4"></textarea>
                </div>
                <div class="field field-wide">
                    <label>Table caption</label>
                    <input type="text" name="exams[__EXAM__][sections][__SECTION__][table_caption]" value="">
                </div>
            </div>
        </div>
    </template>

    <script>
        (function () {
            const template = document.getElementById('section-template');
            let counter = 0;

            document.querySelectorAll('.add-section').forEach(function (button) {
                button.addEventListener('click', function () {
                    const examIndex = button.dataset.examIndex;
                    const container = document.getElementById('sections-' + examIndex);
                    if (!template || !container) return;

                    counter += 1;
                    const sectionId = String(Date.now()) + String(counter);
                    const html = template.innerHTML
                        .replaceAll('__EXAM__', examIndex)
                        .replaceAll('__SECTION__', sectionId);

                    container.insertAdjacentHTML('beforeend', html);
                    const blocks = container.querySelectorAll('.section-block');
                    const last = blocks[blocks.length - 1];
                    if (last) last.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });

            document.addEventListener('click', function (event) {
                const remove = event.target.closest('.remove-section');
                if (!remove) return;

                const block = remove.closest('.section-block');
                if (block) block.remove();
            });

            // Show a preview immediately when an image file is chosen.
            document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
                input.addEventListener('change', function () {
                    const file = input.files && input.files[0];
                    const preview = document.getElementById(input.dataset.preview);
                    const urlInput = document.getElementById(input.dataset.url);

                    if (!file || !preview) return;

                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;
                    if (urlInput) urlInput.value = '';
                });
            });

            // Keep the preview in sync when an image URL is typed.
            document.querySelectorAll('input[type="text"][data-preview-url]').forEach(function (input) {
                input.addEventListener('input', function () {
                    const preview = document.getElementById(input.dataset.previewUrl);
                    if (!preview) return;

                    const value = input.value.trim();
                    if (/^https?:\/\//i.test(value)) {
                        preview.src = value;
                        preview.hidden = false;
                    } else if (value === '') {
                        preview.hidden = true;
                    }
                });
            });
        })();
    </script>
@endsection
