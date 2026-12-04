@props(['name', 'label', 'value' => null])

@pushOnce('head')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <style>
        .ql-toolbar.ql-snow { border-color: var(--color-earth-200); border-radius: .5rem .5rem 0 0; background: var(--color-earth-50); }
        .ql-container.ql-snow { height: auto; border-color: var(--color-earth-200); border-radius: 0 0 .5rem .5rem; font-family: inherit; font-size: .95rem; }
        .ql-editor { min-height: 18rem; }
    </style>
@endPushOnce
@pushOnce('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
@endPushOnce

<div {{ $attributes->merge(['class' => '']) }}
     x-data="{ content: @js(old($name, $value) ?? '') }"
     x-init="
        const quill = new Quill($refs.editor, {
            theme: 'snow',
            placeholder: 'Tulis konten di sini...',
            modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'link'], [{ align: [] }], ['clean']] },
        });
        quill.clipboard.dangerouslyPasteHTML(content);
        quill.on('text-change', () => { content = quill.getLength() > 1 ? quill.root.innerHTML : ''; });
     ">
    <span class="mb-1.5 block text-sm font-medium text-forest-900">{{ $label }}</span>
    <input type="hidden" name="{{ $name }}" :value="content">
    <div x-ref="editor" class="bg-white"></div>
    @error($name)
        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
