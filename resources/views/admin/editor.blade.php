<script src="/template/admin/plugins/summernote/summernote-bs4.min.js"></script>
<script>
    // No "codeview" button: that mode renders pasted HTML without any filtering.
    $('textarea[name="content"]').summernote({
        height: 200,
        toolbar: [
            ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture', 'table']]
        ]
    });
</script>
