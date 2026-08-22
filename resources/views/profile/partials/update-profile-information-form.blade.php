<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="flex flex-col items-center text-center pb-6 mb-2 border-b border-[#E4E4DA]">
            @if ($user->image)
                <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-2 border-[#E4E4DA] mb-3">
            @else
                <div class="w-24 h-24 rounded-full bg-forest-50 text-forest-700 flex items-center justify-center text-3xl font-semibold border-2 border-[#E4E4DA] mb-3">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <label for="image" class="cursor-pointer text-sm font-medium text-forest-700 hover:underline">
                Change Photo
            </label>
            <input id="image" name="image" type="file" class="hidden" onchange="this.form.submit()" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-ink dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-ink-soft dark:text-ink-soft/70 hover:text-ink dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-forest-500 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="age" value="Age" />
            <x-text-input id="age" name="age" type="number" class="mt-1 block w-full" :value="old('age', $user->age)" />
        </div>

        <div>
            <x-input-label for="job_title" value="Job Title" />
            <x-text-input id="job_title" name="job_title" type="text" class="mt-1 block w-full" :value="old('job_title', $user->job_title)" />
        </div>

        <div>
            <x-input-label for="phone" value="Phone" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
        </div>

        <div>
            <x-input-label for="skills" value="Skills (comma separated)" />
            <x-text-input id="skills" name="skills" type="text" class="mt-1 block w-full" :value="old('skills', $user->skills)" />
        </div>

        <div>
            <x-input-label for="bio" value="Bio" />
            <textarea id="bio" name="bio" class="mt-1 block w-full border-[#D9DAD0] rounded-md shadow-sm">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div>
            <x-input-label for="resume" value="Resume (CV)" />
            @if ($user->resume)
                <p class="text-sm text-ink-soft mb-2">
                    Current file:
                    <a href="{{ asset('storage/' . $user->resume) }}" target="_blank" class="text-forest-600 underline">
                        View uploaded CV
                    </a>
                </p>
            @endif
            <input id="resume" name="resume" type="file" class="mt-1 block w-full text-sm text-ink-soft file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-forest-50 file:text-forest-700 hover:file:bg-forest-100" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-ink-soft dark:text-ink-soft/70"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>