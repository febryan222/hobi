<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor {
        min-height: 260px;
        font-size: 15px;
        line-height: 1.7;
        background: #fff;
    }
    .ql-toolbar.ql-snow {
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
        background: #f8fafc;
    }
    .ql-container.ql-snow {
        border-bottom-left-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
    }
</style>

<div id="descriptionEditor">{!! $value ?? '' !!}</div>
<textarea id="description" name="description" class="d-none">{{ $value ?? '' }}</textarea>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
    (function () {
        const quill = new Quill('#descriptionEditor', {
            theme: 'snow',
            placeholder: 'Tulis deskripsi kegiatan di sini...',
            modules: {
                toolbar: [
                    [{ 'font': [] }, { 'size': ['small', false, 'large', 'huge'] }],
                    [{ 'header': [1, 2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'script': 'sub' }, { 'script': 'super' }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }, { 'indent': '-1' }, { 'indent': '+1' }],
                    [{ 'align': [] }],
                    ['blockquote', 'code-block'],
                    ['link', 'image', 'video'],
                    ['clean']
                ]
            }
        });

        const hiddenTextarea = document.getElementById('description');
        const form = hiddenTextarea.closest('form');

        function syncDescription() {
            const html = quill.root.innerHTML.trim();
            hiddenTextarea.value = (html === '<p><br></p>') ? '' : html;
        }

        quill.on('text-change', syncDescription);
        if (form) {
            form.addEventListener('submit', syncDescription);
        }
    })();
</script>
@endpush
