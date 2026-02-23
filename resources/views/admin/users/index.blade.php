<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin: User Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Create User Card -->
            <div class="bg-white/80 dark:bg-gray-800/50 backdrop-blur-lg overflow-hidden shadow-2xl sm:rounded-2xl border border-white/20 dark:border-white/10 mb-8 transition-all hover:shadow-indigo-500/10">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">{{ __('Create New User') }}</h3>
                    
                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-500/10 border border-green-500/20 text-green-600 dark:text-green-400 rounded-lg">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 rounded-lg">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @csrf
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required />
                        </div>

                        <div class="flex items-center">
                            <label for="is_admin" class="inline-flex items-center">
                                <input id="is_admin" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="is_admin" value="1">
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Is Admin') }}</span>
                            </label>
                        </div>

                        <div class="md:col-span-2 text-right">
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                                {{ __('Create User') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Users List Card -->
            <div class="bg-white/80 dark:bg-gray-800/50 backdrop-blur-lg overflow-hidden shadow-2xl sm:rounded-2xl border border-white/20 dark:border-white/10 transition-all hover:shadow-indigo-500/10">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">{{ __('Existing Users') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="py-3 px-4 font-semibold text-sm text-gray-500">{{ __('Name') }}</th>
                                    <th class="py-3 px-4 font-semibold text-sm text-gray-500">{{ __('Email') }}</th>
                                    <th class="py-3 px-4 font-semibold text-sm text-gray-500">{{ __('Role') }}</th>
                                    <th class="py-3 px-4 font-semibold text-sm text-gray-500 text-right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <td class="py-4 px-4">{{ $user->name }}</td>
                                        <td class="py-4 px-4 text-sm text-gray-500">{{ $user->email }}</td>
                                        <td class="py-4 px-4">
                                            @if ($user->is_admin)
                                                <span class="px-2 py-1 text-xs font-semibold bg-indigo-100 text-indigo-700 rounded-full">Admin</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-700 rounded-full">User</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-right">
                                            @if ($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors text-sm font-semibold" onclick="return confirm('Are you sure?')">
                                                        {{ __('Delete') }}
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Current User</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
