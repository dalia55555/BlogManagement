<div class="row text-capitalize">
    <x-text title="{{ __('name') }}" name="name" size="6" value="{{ old('name', $admin->name ?? '') }}"></x-text>
    <x-email title="{{ __('email') }}" name="email" size="6" value="{{ old('email', $admin->email ?? '') }}"></x-email>
    <x-password title="{{ __('password') }}" name="password" size="6"></x-password> 
    <x-number title="{{ __('phone') }}" name="phone" size="6" value="{{ old('phone', $admin->phone ?? '') }}"></x-number>
</div>
<button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('save') }}</button>
   