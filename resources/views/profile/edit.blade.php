<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-gray-900 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="panel p-6 sm:p-8">
                <div class="mb-6 pb-6 border-b border-[#E4E4DA]">
                    <h3 class="font-display font-semibold text-lg text-ink">{{ __('Profile Information') }}</h3>
                    <p class="text-sm text-ink-soft mt-1">{{ __("Update your account's profile information and email address.") }}</p>
                </div>
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="panel p-6 sm:p-8">
                <div class="mb-6 pb-6 border-b border-[#E4E4DA]">
                    <h3 class="font-display font-semibold text-lg text-ink">{{ __('Update Password') }}</h3>
                    <p class="text-sm text-ink-soft mt-1">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
                </div>
                @include('profile.partials.update-password-form')
            </div>

            <div class="panel p-6 sm:p-8 border-brick-100">
                <div class="mb-6 pb-6 border-b border-[#E4E4DA]">
                    <h3 class="font-display font-semibold text-lg text-brick-600">{{ __('Delete Account') }}</h3>
                    <p class="text-sm text-ink-soft mt-1">{{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}</p>
                </div>
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>