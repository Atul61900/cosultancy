@php($sectionLabel = $section['title'] !== '' ? $section['title'] : 'Untitled section')
<div class="section-block">
    <div class="section-head">
        <strong>{{ \Illuminate\Support\Str::limit($sectionLabel, 70) }}</strong>
        <button type="button" class="btn btn-sm remove-section">Remove section</button>
    </div>

    <div class="form-grid">
        <div class="field field-wide">
            <label for="section-{{ $examIndex }}-{{ $sectionKey }}-title">Section title</label>
            <input id="section-{{ $examIndex }}-{{ $sectionKey }}-title" type="text" name="exams[{{ $examIndex }}][sections][{{ $sectionKey }}][title]" value="{{ $section['title'] }}">
        </div>
        <div class="field field-wide">
            <label for="section-{{ $examIndex }}-{{ $sectionKey }}-paragraphs">Paragraphs</label>
            <textarea id="section-{{ $examIndex }}-{{ $sectionKey }}-paragraphs" name="exams[{{ $examIndex }}][sections][{{ $sectionKey }}][paragraphs]" rows="4" data-rich="1">{{ $section['paragraphs'] }}</textarea>
            <p class="field-help">Separate paragraphs with a blank line.</p>
        </div>
        <div class="field field-wide">
            <label for="section-{{ $examIndex }}-{{ $sectionKey }}-bullets">Bullets</label>
            <textarea id="section-{{ $examIndex }}-{{ $sectionKey }}-bullets" name="exams[{{ $examIndex }}][sections][{{ $sectionKey }}][bullets]" rows="4" data-rich="1">{{ $section['bullets'] }}</textarea>
            <p class="field-help">One bullet per line.</p>
        </div>
        <div class="field field-wide">
            <label for="section-{{ $examIndex }}-{{ $sectionKey }}-notes">Notes</label>
            <textarea id="section-{{ $examIndex }}-{{ $sectionKey }}-notes" name="exams[{{ $examIndex }}][sections][{{ $sectionKey }}][notes]" rows="3" data-rich="1">{{ $section['notes'] }}</textarea>
            <p class="field-help">One note per line. These appear as numbered footnotes under the table.</p>
        </div>
        <div class="field field-wide">
            <label for="section-{{ $examIndex }}-{{ $sectionKey }}-table-columns">Table columns</label>
            <input id="section-{{ $examIndex }}-{{ $sectionKey }}-table-columns" type="text" name="exams[{{ $examIndex }}][sections][{{ $sectionKey }}][table_columns]" value="{{ $section['table_columns'] }}">
            <p class="field-help">One line of column headings separated by |. Leave all three table fields blank for no table.</p>
        </div>
        <div class="field field-wide">
            <label for="section-{{ $examIndex }}-{{ $sectionKey }}-table-rows">Table rows</label>
            <textarea id="section-{{ $examIndex }}-{{ $sectionKey }}-table-rows" name="exams[{{ $examIndex }}][sections][{{ $sectionKey }}][table_rows]" rows="5">{{ $section['table_rows'] }}</textarea>
            <p class="field-help">One row per line, with cells separated by |.</p>
        </div>
        <div class="field field-wide">
            <label for="section-{{ $examIndex }}-{{ $sectionKey }}-table-caption">Table caption</label>
            <input id="section-{{ $examIndex }}-{{ $sectionKey }}-table-caption" type="text" name="exams[{{ $examIndex }}][sections][{{ $sectionKey }}][table_caption]" value="{{ $section['table_caption'] }}">
        </div>
    </div>
</div>
