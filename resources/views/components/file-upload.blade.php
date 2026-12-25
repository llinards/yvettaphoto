@props(['name', 'multiple' => false])

<input type="file" class="form-control-file" name="{{ $multiple ? $name.'[]' : $name }}" id="{{ $name }}" @if ($multiple) multiple @endif>

<script type="module">
  FilePond.registerPlugin(FilePondPluginFileValidateType, FilePondPluginFileValidateSize, FilePondPluginImagePreview);

  FilePond.create(document.getElementById('{{ $name }}'), {
    server: {
      url: '{{ route('admin.uploads.store') }}',
      headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
    },
    maxFileSize: '100MB',
    acceptedFileTypes: ['image/*'],
    allowReorder: true,
    labelIdle: '{{ $multiple ? 'Pievienot bildes' : 'Pievienot bildi' }}',
  });
</script>
