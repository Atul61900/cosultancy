@extends('admin.layout')

@section('title', ($record ? 'Edit ' : 'Add ').Illuminate\Support\Str::singular($title).' | EDUCITY Admin')
@section('heading', $record ? 'Edit '.$title : 'Add '.$title)

@section('content')
    @php
        $action = $record
            ? route('admin.content.update', [$resource, $record->getKey()])
            : route('admin.content.store', $resource);
    @endphp

    <div class="page-head">
        <div>
            <h2>{{ $record ? 'Edit record' : 'New record' }}</h2>
            <p>Fields marked with an asterisk are required.</p>
        </div>
        <a class="btn" href="{{ route('admin.content.index', $resource) }}">Back to {{ strtolower($title) }}</a>
    </div>

    <form class="card card-pad" method="POST" action="{{ $action }}" enctype="multipart/form-data">
        @csrf
        @if ($record)
            @method('PUT')
        @endif

        <div class="form-grid">
            @foreach ($fields as $field)
                @php
                    $name = $field['name'];
                    $type = $field['type'];
                    $wide = in_array($type, ['textarea', 'json', 'file'], true);
                    $value = old($name);

                    if ($value === null && $record) {
                        if ($type === 'multiselect') {
                            $value = $name === 'destinations' ? $record->destinations->pluck('id')->all() : [];
                        } elseif ($type !== 'password') {
                            $value = data_get($record, $name);
                        }
                    }

                    if ($type === 'number' && $value === null) {
                        $value = 0;
                    }

                    $required = ! empty($field['required']) && $type !== 'file';
                @endphp

                <div class="field {{ $wide ? 'field-wide' : '' }}">
                    <label for="field-{{ $name }}">{{ $field['label'] }}@if (! empty($field['required'])) <span aria-hidden="true">*</span>@endif</label>

                    @if ($type === 'textarea')
                        <textarea id="field-{{ $name }}" name="{{ $name }}" @required($required)>{{ $value }}</textarea>

                    @elseif ($type === 'json')
                        @php($jsonValue = is_array($value) ? json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $value)
                        <textarea class="json-field" id="field-{{ $name }}" name="{{ $name }}">{{ $jsonValue }}</textarea>

                    @elseif ($type === 'file')
                        <input class="image-url" id="field-{{ $name }}" type="text" name="{{ $name }}" value="{{ $value }}" placeholder="Paste an image URL or upload a file below">
                        <input class="field-help image-file" id="file-{{ $name }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" data-url="field-{{ $name }}" data-preview="preview-{{ $name }}">
                        <div class="image-tools">
                            <img class="image-preview" id="preview-{{ $name }}" src="{{ $value }}" alt="Image preview" @if (! $value) hidden @endif>
                            <button class="btn btn-sm image-crop-open" type="button" data-file="file-{{ $name }}" data-url="field-{{ $name }}" data-preview="preview-{{ $name }}" hidden>Crop / adjust image</button>
                        </div>
                        <p class="field-help">Paste an image URL or upload a JPG, PNG or WebP image (max 2 MB). After choosing a file you can crop and reposition it.</p>

                    @elseif ($type === 'checkbox')
                        <input type="hidden" name="{{ $name }}" value="0">
                        <input id="field-{{ $name }}" type="checkbox" name="{{ $name }}" value="1" @checked((bool) $value)>

                    @elseif ($type === 'select' || $type === 'multiselect')
                        <select id="field-{{ $name }}" name="{{ $name }}{{ $type === 'multiselect' ? '[]' : '' }}" @if ($type === 'multiselect') multiple @endif @required($required)>
                            @if ($type === 'select' && ! isset($field['optionsFrom']))
                                @foreach ($field['options'] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            @else
                                @php($selected = is_array($value) ? array_map('strval', $value) : [(string) $value])
                                @foreach ($options[$field['optionsFrom']] as $option)
                                    <option value="{{ $option->getKey() }}" @selected(in_array((string) $option->getKey(), $selected, true))>{{ $option->name }}</option>
                                @endforeach
                            @endif
                        </select>

                    @else
                        <input id="field-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $value }}" @required($required)>
                    @endif

                    @if (! empty($field['help']))
                        <p class="field-help">{{ $field['help'] }}</p>
                    @endif

                    @error($name)
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">{{ $record ? 'Save changes' : 'Create record' }}</button>
                <a class="btn" href="{{ route('admin.content.index', $resource) }}">Cancel</a>
            </div>
        </div>
    </form>

    <div id="crop-modal" class="crop-modal" hidden>
        <div class="crop-dialog">
            <div class="crop-head"><strong>Crop / adjust image</strong><button type="button" id="crop-close" aria-label="Close">&times;</button></div>
            <div class="crop-stage"><canvas id="crop-canvas" aria-label="Image crop preview"></canvas></div>
            <div class="crop-controls">
                <label>Zoom <input id="crop-zoom" type="range" min="1" max="3" step="0.01" value="1"></label>
                <label>Shape
                    <select id="crop-shape">
                        <option value="1.7778">Wide (16:9)</option>
                        <option value="1">Square</option>
                        <option value="0.75">Portrait (3:4)</option>
                        <option value="1.5">Landscape (3:2)</option>
                    </select>
                </label>
            </div>
            <p class="field-help">Drag the image to reposition it, then apply the crop.</p>
            <div class="crop-actions">
                <button class="btn" type="button" id="crop-cancel">Cancel</button>
                <button class="btn btn-primary" type="button" id="crop-apply">Apply crop</button>
            </div>
        </div>
    </div>

    <script>
    (function () {
        const modal = document.getElementById('crop-modal');
        const canvas = document.getElementById('crop-canvas');
        const ctx = canvas.getContext('2d');
        const zoomInput = document.getElementById('crop-zoom');
        const shapeInput = document.getElementById('crop-shape');
        const fileInputs = document.querySelectorAll('.image-file');
        if (!modal || !canvas || !fileInputs.length) return;

        let image = null, active = null, offsetX = 0, offsetY = 0;
        let dragging = false, lastX = 0, lastY = 0;

        function frame() {
            const ratio = parseFloat(shapeInput.value) || 16 / 9;
            let w = 480, h = Math.round(w / ratio);
            if (h > 320) { h = 320; w = Math.round(h * ratio); }
            return { w: w, h: h };
        }

        function scaleFor(w, h) {
            return Math.max(w / image.width, h / image.height) * parseFloat(zoomInput.value);
        }

        function render() {
            if (!image) return;
            const box = frame();
            canvas.width = box.w;
            canvas.height = box.h;
            const scale = scaleFor(box.w, box.h);
            const dw = image.width * scale, dh = image.height * scale;
            offsetX = Math.min(0, Math.max(box.w - dw, offsetX));
            offsetY = Math.min(0, Math.max(box.h - dh, offsetY));
            ctx.clearRect(0, 0, box.w, box.h);
            ctx.drawImage(image, offsetX, offsetY, dw, dh);
        }

        function open(input) {
            const file = input.files && input.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const objectUrl = URL.createObjectURL(file);
            const img = new Image();
            img.onload = function () {
                image = img;
                active = input;
                offsetX = 0; offsetY = 0;
                zoomInput.value = '1';
                URL.revokeObjectURL(objectUrl);
                modal.hidden = false;
                render();
            };
            img.src = objectUrl;
        }

        fileInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                const file = input.files && input.files[0];
                const preview = document.getElementById(input.dataset.preview);
                const button = document.querySelector('.image-crop-open[data-file="' + input.id + '"]');
                if (file && preview) { preview.src = URL.createObjectURL(file); preview.hidden = false; }
                if (button) button.hidden = false;
                open(input);
            });
        });

        document.querySelectorAll('.image-crop-open').forEach(function (button) {
            button.addEventListener('click', function () { open(document.getElementById(button.dataset.file)); });
        });

        document.querySelectorAll('.image-url').forEach(function (input) {
            input.addEventListener('change', function () {
                const preview = document.getElementById(input.id.replace('field-', 'preview-'));
                if (!preview) return;
                const value = input.value.trim();
                if (/^https?:\/\//i.test(value)) { preview.src = value; preview.hidden = false; }
                else { preview.hidden = true; }
            });
        });

        zoomInput.addEventListener('input', render);
        shapeInput.addEventListener('change', function () { offsetX = 0; offsetY = 0; render(); });

        canvas.addEventListener('pointerdown', function (event) {
            dragging = true; lastX = event.clientX; lastY = event.clientY;
            canvas.setPointerCapture(event.pointerId);
        });
        canvas.addEventListener('pointermove', function (event) {
            if (!dragging) return;
            offsetX += event.clientX - lastX;
            offsetY += event.clientY - lastY;
            lastX = event.clientX; lastY = event.clientY;
            render();
        });
        canvas.addEventListener('pointerup', function () { dragging = false; });
        canvas.addEventListener('pointercancel', function () { dragging = false; });

        function close() { modal.hidden = true; }
        document.getElementById('crop-close').addEventListener('click', close);
        document.getElementById('crop-cancel').addEventListener('click', close);

        document.getElementById('crop-apply').addEventListener('click', function () {
            if (!image || !active) return;
            const box = frame();
            const factor = Math.min(3, 1600 / box.w);
            const out = document.createElement('canvas');
            out.width = Math.round(box.w * factor);
            out.height = Math.round(box.h * factor);
            const octx = out.getContext('2d');
            const scale = scaleFor(box.w, box.h) * factor;
            octx.drawImage(image, offsetX * factor, offsetY * factor, image.width * scale, image.height * scale);

            const original = active.files[0];
            const mime = original.type || 'image/jpeg';
            const ext = mime === 'image/png' ? 'png' : mime === 'image/webp' ? 'webp' : 'jpg';
            const name = original.name.replace(/\.[^.]+$/, '') + '-cropped.' + ext;

            const save = function (quality) {
                out.toBlob(function (blob) {
                    if (blob.size > 2 * 1024 * 1024 && quality > 0.5) { save(quality - 0.1); return; }
                    const transfer = new DataTransfer();
                    transfer.items.add(new File([blob], name, { type: mime }));
                    active.files = transfer.files;

                    const urlInput = document.getElementById(active.dataset.url);
                    if (urlInput) urlInput.value = '';
                    const preview = document.getElementById(active.dataset.preview);
                    if (preview) { preview.src = URL.createObjectURL(blob); preview.hidden = false; }
                    close();
                }, mime, quality);
            };
            save(0.9);
        });
    })();
    </script>
@endsection
