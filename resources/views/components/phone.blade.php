<div class="col-12 col-md-{{ $size ?? 12 }}">
    <div class="form-group">
        <label for="{{ $name }}">{{ $title }}</label>
        <div class="input-group">
            <input type="text" name="country_code" value="{{ $countryCode }}" placeholder="Code"
                class="form-control {{ $extraClass ?? '' }}" style="width: 30%;">
            <input type="text" name="phone" value="{{ $phoneNumber }}" placeholder="Number"
                class="form-control {{ $extraClass ?? '' }}" style="width: 70%;">
        </div>
    </div>
    @error('country_code')
        <span style="color: red">{{ $message }}</span><br>
    @enderror
    @error('phone')
        <span style="color: red">{{ $message }}</span><br>
    @enderror
</div>
