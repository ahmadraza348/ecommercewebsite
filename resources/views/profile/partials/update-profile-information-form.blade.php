<section>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6"enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>


            <div class="avatar-upload">
                <div class="avatar-edit">
                    <input type='file'id="imageUpload"name="image" accept=".png, .jpg, .jpeg"
                        onchange="previewFile()" />
                    <label for="imageUpload"></label>
                </div>
                @if ($user->image)
                    <div class="avatar-preview">
                        <img id="imagePreview" src="{{ asset('product/' . $user->image) }}">
                    </div>
                @else
                    <div class="avatar-preview">
                        <img id="imagePreview" src="{{ asset('frontend/img/no-profile.png') }}">
                    </div>
                @endif
            </div>

            <x-input-error class="mt-2" :messages="$errors->get('image')" />
        </div>


        <div class="form-group">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="form-control block" :value="old('name', $user->name)"
                required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="form-group">
            <x-input-label for="phone" :value="__('Phone')" />
            <x-text-input id="phone" name="phone" type="number" class="form-control block w" :value="old('phone', $user->phone)"
                required autofocus autocomplete="phone" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="gender" :value="__('Gender')" />

            <div class="form-check">
                <label class="form-check-label">
                    <input type="radio" class="form-check-input" name="gender" id="male" value="male"
                        @if ($user->gender === 'male') checked @endif>
                    Male
                </label>
            </div>

            <div class="form-check">
                <label class="form-check-label">
                    <input type="radio" class="form-check-input" name="gender" id="female" value="female"
                        @if ($user->gender === 'female') checked @endif>
                    Female
                </label>
            </div>

            <div class="form-check">
                <label class="form-check-label">
                    <input type="radio" class="form-check-input" name="gender" id="rather" value="rather"
                        @if ($user->gender === 'rather') checked @endif>
                    Rather not to say
                </label>
            </div>

            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>



        <div class="form-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class=" block form-control" :value="old('email', $user->email)"
                required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
