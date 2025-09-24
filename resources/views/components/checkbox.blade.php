<div class="col-{{ $size ?? 12 }}">

<div class="form-group">
    <label class="font-weight-bolder">
        {{ $title }}
    </label>
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" {{ $checked ? 'checked' : '' }} class="field {{ $extraClass }}">
    <p class="help-block"></p>
    @error($name)
        <span style="color: red">{{ $message }}</span>
    @enderror
</div>

</div>