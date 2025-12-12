<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
            {{ __('Delete Admin Account') }}
        </h2>

        <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">
            {{ __('Once your admin account is deleted, all of its resources and data will be permanently deleted. Please ensure you want to proceed.') }}
        </p>
    </header>

    <!-- Tombol delete -->
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-admin-deletion')"
        class="bg-red-600 text-white hover:bg-red-700 border-none"
    >
        {{ __('Delete Account') }}
    </x-danger-button>

    <x-modal name="confirm-admin-deletion" :show="$errors->adminDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('admin.profile.destroy') }}" class="p-6 bg-white dark:bg-gray-900 rounded-lg">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                {{ __('Are you sure you want to delete this admin account?') }}
            </h2>

            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                {{ __('Once deleted, all admin data will be permanently removed. Enter your password to confirm.') }}
            </p>

            <div class="mt-4">
                <x-input-label for="password" value="{{ __('Password') }}" class="block text-gray-900 dark:text-gray-100 mb-1" />
                
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full px-3 py-2 border rounded text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700"
                    placeholder="{{ __('Password') }}"
                    required
                />

                <x-input-error :messages="$errors->adminDeletion->get('password')" class="mt-2 text-red-500" />
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-secondary-button
                    x-on:click="$dispatch('close')"
                    class="bg-gray-300 dark:bg-gray-600 text-gray-900 dark:text-white"
                >
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="bg-red-600 hover:bg-red-700 text-white">
                    {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
