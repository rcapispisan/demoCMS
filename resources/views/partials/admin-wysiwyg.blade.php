<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/suneditor@2.47.0/dist/css/suneditor.min.css">
<script src="https://cdn.jsdelivr.net/npm/suneditor@2.47.0/dist/suneditor.min.js"></script>
<style>
    .sun-editor {
        border-radius: 6px;
        border-color: #ddd;
        font-family: inherit;
    }
    .sun-editor .se-toolbar {
        border-radius: 6px 6px 0 0;
        background: #f8fafc;
    }
    textarea.wysiwyg-html-block[data-wysiwyg-ready] {
        display: none;
    }
</style>
<script>
    (function () {
        window.__adminWysiwygEditors = window.__adminWysiwygEditors || new Map();

        function registerMediaLibraryPlugin() {
            if (typeof SUNEDITOR === 'undefined' || SUNEDITOR.plugins.mediaLibrary) {
                return;
            }

            SUNEDITOR.plugins.mediaLibrary = {
                name: 'mediaLibrary',
                display: 'command',
                title: 'Insert image from uploads',
                innerHTML: '<span class="se-btn-text" style="font-size:11px;">Image</span>',
                action: function () {
                    if (typeof window.openAdminWysiwygMediaPicker === 'function') {
                        window.openAdminWysiwygMediaPicker(this);
                    }
                },
            };
        }

        window.initAdminWysiwyg = function (root) {
            if (typeof SUNEDITOR === 'undefined') {
                return;
            }

            registerMediaLibraryPlugin();

            root = root || document;
            root.querySelectorAll('textarea.wysiwyg-html-block:not([data-wysiwyg-ready])').forEach(function (ta) {
                ta.setAttribute('data-wysiwyg-ready', '1');

                const editor = SUNEDITOR.create(ta, {
                    height: '220px',
                    minHeight: '140px',
                    width: '100%',
                    display: 'block',
                    buttonList: [
                        ['undo', 'redo'],
                        ['bold', 'italic', 'underline'],
                        ['list', 'link'],
                        ['mediaLibrary'],
                        ['codeView'],
                    ],
                });

                window.__adminWysiwygEditors.set(ta, editor);
            });
        };

        window.syncAdminWysiwyg = function () {
            window.__adminWysiwygEditors.forEach(function (editor, ta) {
                ta.value = editor.getContents();
            });
        };
    })();
</script>
