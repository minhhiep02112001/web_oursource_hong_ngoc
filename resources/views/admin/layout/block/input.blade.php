{{-- Một ô nhập: name, label, type (text|number|textarea|editor|select|image|images), options, placeholder, note, required --}}
@php $type = $type ?? 'text'; @endphp
<div class="form-group">
    <label>{{ $label }} @if ($required ?? false)<span class="text-danger">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" class="form-control" rows="{{ $rows ?? 3 }}" placeholder="{{ $placeholder ?? '' }}"></textarea>
    @elseif ($type === 'editor')
        <textarea name="{{ $name }}" id="{{ $name }}" class="form-control tinymce" rows="10"></textarea>
    @elseif ($type === 'select')
        <select name="{{ $name }}" class="form-control {{ $class ?? '' }}" @if ($multiple ?? false) multiple @endif>
            @isset($empty)<option value="">{{ $empty }}</option>@endisset
            @foreach ($options as $value => $text)
                <option value="{{ $value }}">{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($type === 'image' || $type === 'images')
        <div class="parent-upload" data-field="{{ $name }}">
            <input type="file" class="document_upload" name="files" accept="image/*" @if ($type === 'images') multiple @endif>
        </div>
    @else
        <input type="{{ $type }}" name="{{ $name }}" class="form-control" value="{{ $value ?? '' }}" placeholder="{{ $placeholder ?? '' }}" @if ($type === 'number') step="{{ $step ?? 1 }}" @endif>
    @endif
    @isset($note)<small class="text-muted">{{ $note }}</small>@endisset
</div>
