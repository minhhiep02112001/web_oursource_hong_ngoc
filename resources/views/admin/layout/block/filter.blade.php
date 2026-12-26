{{-- Một ô lọc: name, label, placeholder, options (bỏ trống là ô chữ) --}}
<div class="form-group">
    <label for="filter_{{ $name }}">{{ $label }}</label>
    @isset($options)
        <select name="params[{{ $name }}]" id="filter_{{ $name }}" class="form-control input-sm">
            <option value="">Tất cả</option>
            @foreach ($options as $value => $text)
                <option value="{{ $value }}">{{ $text }}</option>
            @endforeach
        </select>
    @else
        <input type="text" name="params[{{ $name }}]" id="filter_{{ $name }}" class="form-control input-sm" placeholder="{{ $placeholder ?? '' }}">
    @endisset
</div>
