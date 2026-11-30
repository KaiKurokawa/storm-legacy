<script>
document.addEventListener('keydown', function (event) {
    var field = document.getElementById('textareaid');
    if (!field || !event.ctrlKey || !event.shiftKey || event.keyCode !== 90) {
        return;
    }
    event.preventDefault();
    var start = field.selectionStart;
    field.value = field.value.slice(0, start) + '°' + field.value.slice(field.selectionEnd);
    field.focus();
    field.setSelectionRange(start + 1, start + 1);
});
</script>
